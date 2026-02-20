@extends('layouts.guest')

@section('title','Pay Now')

@section('content')

<h2 class="text-xl font-semibold mb-4">Pay for Booking #{{ $booking->id }}</h2>

<form id="payment-form">
    @csrf
    <div id="card-element" class="border p-3"></div>
    <button class="mt-4 bg-green-600 text-white px-4 py-2 rounded">Pay Now</button>
</form>

<script src="https://js.stripe.com/v3/"></script>
<script>
const stripe = Stripe("{{ config('services.stripe.key') }}");
const elements = stripe.elements();
const card = elements.create('card', { hidePostalCode: true });
card.mount('#card-element');

document.getElementById('payment-form').addEventListener('submit', async (e) => {
    e.preventDefault();

    const {paymentMethod, error} = await stripe.createPaymentMethod({
        type: 'card',
        card: card
    });

    if(error){
        alert(error.message);
        return;
    }

    fetch("{{ route('guest.booking.pay.process', $booking->id) }}", {
        method: "POST",
        headers: {
            "Content-Type":"application/json",
            "X-CSRF-TOKEN":"{{ csrf_token() }}"
        },
        body: JSON.stringify({ payment_method: paymentMethod.id })
    })
    .then(res => res.json())
    .then(data => {
        if(data.success){
            window.location.href = "{{ route('guest.bookings') }}";
        } else {
            alert(data.message);
        }
    });
});
</script>

@endsection
