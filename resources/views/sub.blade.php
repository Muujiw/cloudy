<x-app-layout>
<div class="py-12">
        <div class="max-w-7xl mr-4 ml-4 lg:mx-auto mx-auto sm:px-6 lg:px-8">
        <script src="https://js.stripe.com/v3/"></script>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <p class="text-center border-b border-gray-200 text-sky-600 lg:mr-64 lg:ml-64 text-4xl pt-8 pb-12">{{$name->name}}
                </p>


<div class="flex flex-col justify-center items-center pt-12 pb-8">
<form class="m-4" id="payment-form" action="/sub" method="POST">
<input type="hidden" name="price" value="{{$name->price_id}}">
@csrf
      <label class="relative flex flex-col">
    <span class="font-bold  mb-3">Card number</span>
    <div id="card-number-element" class="rounded-md peer w-96 pl-12 pr-2 py-2 border-2 border-gray-200 placeholder-gray-300"></div>    <svg xmlns="http://www.w3.org/2000/svg" class="absolute bottom-0 left-0 -mb-0.5 transform translate-x-1/2 -translate-y-1/2 text-black peer-placeholder-shown:text-gray-300 h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
    </svg>
  </label>
    <div class="flex pt-12 flex-row justify-between gap-12">
  <label class="relative flex-1 flex flex-col">
    <span class="font-bold mb-3">Expire date</span>
    <div id="card-expiry-element" class="rounded-md peer w-96 pl-12 pr-2 py-2 border-2 border-gray-200 placeholder-gray-300"></div>
    <svg xmlns="http://www.w3.org/2000/svg" class="absolute bottom-0 left-0 -mb-0.5 transform translate-x-1/2 -translate-y-1/2 text-black peer-placeholder-shown:text-gray-300 h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
    </svg>
  </label>

  <label class="relative flex-1 flex flex-col">
    <span class="font-bold flex items-center gap-3 mb-3">
      CVC/CVV
      <span class="relative group">
        <span class="hidden group-hover:flex justify-center items-center px-2 py-1 text-xs absolute -right-2 transform translate-x-full -translate-y-1/2 w-max top-1/2 bg-black text-white"> Hey ceci est une infobulle !</span>
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
      </span>
    </span>
    <div id="card-cvc-element" class="rounded-md peer w-96 pl-12 pr-2 py-2 border-2 border-gray-200 placeholder-gray-300"></div>
    <svg xmlns="http://www.w3.org/2000/svg" class="absolute bottom-0 left-0 -mb-0.5 transform translate-x-1/2 -translate-y-1/2 text-black peer-placeholder-shown:text-gray-300 h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
    </svg>
  </label>
</div>
<p class="text-xl text-gray-500 pt-12 text-center">Total : <b> {{$name->cost / 100}}€</b></p>
  <button class="mt-12 bg-green-500 text-white rounded-md py-2 px-4">Payer</button>
</form>
</div>

<script>
    const stripe = Stripe("{{env('STRIPE_KEY')}}");
    const elements = stripe.elements();

    const cardNumber = elements.create('cardNumber');
    cardNumber.mount('#card-number-element');

    const cardCvc = elements.create('cardCvc');
    cardCvc.mount('#card-cvc-element');

    const cardExpiry = elements.create('cardExpiry');
    cardExpiry.mount('#card-expiry-element');

    const form = document.getElementById('payment-form');
    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const { token, error } = await stripe.createToken(cardNumber);

        if (error) {
            console.error(error.message);
        } else {
            console.log(token.id);

            const hiddenInput = document.createElement('input');
            hiddenInput.setAttribute('type', 'hidden');
            hiddenInput.setAttribute('name', 'stripeToken');
            hiddenInput.setAttribute('value', token.id);
            form.appendChild(hiddenInput);

            form.submit();
        }
    });
</script>
</x-app-layout>




