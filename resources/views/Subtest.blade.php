<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
        <script src="https://js.stripe.com/v3/"></script>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                
                <form id="payment-form" action="/sub" method="POST">
    @csrf
  <!-- Les champs du formulaire pour les détails de la carte -->
  <div>
    <label>
      Numéro de carte
      <div id="card-element"></div>
    </label>
    
  </div>
  <input type="hidden" name="price" value="price_1NZmykGTNS6M5tkWrUxcNB48">
  <button type="submit">Payer</button>

</form>
<form action="/sub" method="POST">
    @csrf
  <input type="hidden" name="price" value="price_1NZmykGTNS6M5tkWrUxcNB48">
  Changer d'abonnement
  <br>
  <button type="submit">Payer</button>
</form>
<form action="/upload" method="POST" enctype="multipart/form-data">
    @csrf
  <input type="file" name="file">
  <button type="submit">Envoyer</button>
</form>
                </div>
            </div>
        </div>

    <script>

        // Créer une instance de Stripe
        const stripe = Stripe("{{env('STRIPE_KEY')}}");

        // Créer un élément de carte de crédit pour gérer les détails de la carte
        const elements = stripe.elements();
        const cardElement = elements.create('card');

        // Ajouter l'élément de carte au formulaire
        cardElement.mount('#card-element');

        // Gérer la soumission du formulaire
        const form = document.getElementById('payment-form');
        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            const { token, error } = await stripe.createToken(cardElement);

    if (error) {
      // Gestion des erreurs, par exemple afficher un message d'erreur à l'utilisateur
      console.error(error.message);
    } else {
      // Utilisez le token de carte pour effectuer le paiement ou d'autres opérations
      console.log(token.id);

      // Ajoutez le token de carte à un champ caché du formulaire pour l'envoyer au serveur
      const hiddenInput = document.createElement('input');
      hiddenInput.setAttribute('type', 'hidden');
      hiddenInput.setAttribute('name', 'stripeToken');
      hiddenInput.setAttribute('value', token.id);
      form.appendChild(hiddenInput);

      // Soumettez ensuite le formulaire à votre serveur pour effectuer le paiement
      form.submit();
    }
  });
    </script>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
