<x-app-layout>
    <style>
@import url("https://fonts.googleapis.com/css?family=Signika+Negative:300,400&display=swap");
*,
*:before,
*:after {
  box-sizing: border-box;
  position: relative;
  letter-spacing: 0.04em;
}
.section {
  height: 50vh;
  width: 100%;
  position: relative;
  padding: 0;
  text-align: center;
  overflow: hidden;
  display: flex;
  justify-content: center;
  align-items: center;
}
.bg1 {
  background-color: white;
}
.bg2 {
  background-color: white;
}
h1 {
  font-size: 40px;
  line-height: 1.2;
  margin: 0;
}
.revealUp {
  opacity: 0;
  visibility: hidden;
}
.spacer {
  height: 50vh;
  background-color: #000;
}
</style>
<div class="bg-slate-50 w-full h-full">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/meyer-reset/2.0/reset.min.css"></script>
    <script src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/16327/gsap-latest-beta.min.js?r=5426"></script>
    <script src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/16327/ScrollTrigger.min.js"></script>
    

    
        <div class="h-full sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">

                <div class="p-6 mt-64 bg-white border-b border-gray-200">
                    <div class="flex flex-col justify-center items-center">
                        <h1 class="text-3xl text-center font-bold text-gray-900">Bienvenue sur notre site de partage de fichiers chiffré et sécurisé</h1>
                        <p class="text-xl text-center pt-2 text-gray-600">L'endroit idéal pour stocker vos fichiers en toute sécurité.</p>
                    <p class="text-xl font-bold text-center mt-20 text-gray-600">Découvrez ce que nous proposons ci-dessous 👇</p>
                    </div>

<div class="section bg1 mt-40">
  <h1 class="revealUp"><img class="w-52" src="{{ asset('key.svg') }}"></h1>
</div>
<div class="text-center font-bold text-xl">
    Chiffrement robuste
</div>
<p class="text-center text-gray-600 lg:mr-64 lg:ml-64 pt-8 pb-12">Toutes les données sont chiffrées avec un chiffrement AES-256. Les données sont chiffrés sur nos serveurs avant d'être écrites sur nos disques durs. Ainsi, nous ne pouvons pas lire vos fichiers.</p>

<div class="section bg2">
  <h1 class="revealUp"><img src="{{ asset('thunder.svg') }}" class="w-52"></h1>
</div>
<div class="text-center font-bold text-xl">
    Vitesse de transfert
</div>
<p class="text-center text-gray-600 lg:mr-64 lg:ml-64 pt-8 pb-12">Nous avons optimisé notre infrastructure pour vous offrir des vitesses de téléchargement et de téléversement ultra-rapides. Ainsi, vous pouvez partager vos fichiers en toute simplicité.</p>
<div class="section bg2">
  <h1 class="revealUp"><img src="{{ asset('incognito.svg') }}" class="w-52"></h1>
</div>
<div class="text-center font-bold text-xl">
    Confidentialité
</div>
<p class="text-center text-gray-600 lg:mr-64 lg:ml-64 pt-8 pb-12"> Nous ne collectons aucune donnée personnelle (Mis à part les données lié a votre moyen de paiement.). Nous ne vendons pas vos données. Nous ne partageons pas vos données. Nous ne pouvons pas lire vos fichiers. Chez nous, la confidentialité est une prioritée.</p>

                </div>
                

<p class="text-center border-b border-gray-200 text-gray-600 lg:mr-64 lg:ml-64 pt-8 pb-12">Découvrez nos offres</p>
  <p class="text-center text-gray-600 lg:mr-64 lg:ml-64 pt-8 pb-12">Comme il s'agit d'un projet personnel et non d'un véritable business, vous pouvez utiliser la carte 4242424242424242 06/27 123 pour tester les fonctionnalités premium.</p>

<div class="flex flex-col lg:flex-row justify-center mx-auto pb-12 pt-12 gap-12">
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="p-5">
            <div class="flex flex-col">
                <div class="text-gray-400 text-center text-2xl font-bold">Basic</div>
                <div class="flex justify-center">
                    <div class="text-6xl font-bold text-gray-900">0€</div>
                </div>
                <div class="flex justify-center">
                    <div class="text-gray-400 text-xl font-bold">/mois</div>
                </div>
                <p class="text-center text-gray-600 mt-4">- 100 Mo de stockage</p>
                <div class="flex justify-center">
                    <a href="{{ route('register') }}">
                    <button class="bg-sky-400 w-32 animate-pulse text-white font-bold py-2 px-4 rounded mt-4">Essayer</button>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="p-5">
            <div class="flex flex-col">
                <div class="text-sky-400 text-center text-2xl font-bold">Cloudy+</div>
                <div class="flex justify-center">
                    <div class="text-6xl font-bold text-gray-900">2.50€</div>
                </div>
                <div class="flex justify-center">
                    <div class="text-gray-400 text-xl font-bold">/mois</div>
                </div>
                <p class="text-center text-gray-600 mt-4">- 125 Mo de stockage</p>
                <div class="flex justify-center">
                <a href="/sub/Cloudy+">
                    <button class="bg-sky-400 w-32 hover:animate-pulse text-white font-bold py-2 px-4 rounded mt-4">S'abonner</button>
                </a>
                </div>
            
            </div>
        </div>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="p-5">
            <div class="flex flex-col">
                <div class="text-sky-400 text-center text-2xl font-bold">Cloudy++</div>
                <div class="flex justify-center">
                    <div class="text-6xl font-bold text-gray-900">5€</div>
                </div>
                <div class="flex justify-center">
                    <div class="text-gray-400 text-xl font-bold">/mois</div>
                </div>
                <p class="text-center text-gray-600 mt-4">- 150 Mo de stockage</p>
                <div class="flex justify-center">
                <a href="/sub/Cloudy++">
                    <button class="bg-sky-400 w-32 hover:animate-pulse text-white font-bold py-2 px-4 rounded mt-4">S'abonner</button>
                </a>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="p-5">
            <div class="flex flex-col">
                <div class="text-sky-400 text-center text-2xl font-bold">Cloudy+++</div>
                <div class="flex justify-center">
                    <div class="text-6xl font-bold text-gray-900">7.50€</div>
                </div>
                <div class="flex justify-center">
                    <div class="text-gray-400 text-xl font-bold">/mois</div>
                </div>
                <p class="text-center text-gray-600 mt-4">- 175 Mo de stockage</p>
                <div class="flex justify-center">
                    <a href="/sub/Cloudy+++">
                    <button class="bg-sky-400 w-32 hover:animate-pulse text-white font-bold py-2 px-4 rounded mt-4">S'abonner</button>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>







            
                    
            
              <script>
                if (window.location.href.indexOf("#plans") > -1) {
  window.addEventListener("load", () => {
    const pageHeight = document.documentElement.scrollHeight;

    window.scrollTo({
      top: pageHeight,
      behavior: "smooth"
    });
  });
}
                    gsap.registerPlugin(ScrollTrigger);
// REVEAL //
gsap.utils.toArray(".revealUp").forEach(function (elem) {
  ScrollTrigger.create({
    trigger: elem,
    start: "top 80%",
    end: "bottom 20%",
    
    onEnter: function () {
      gsap.fromTo(
        elem,
        { y: 100, autoAlpha: 0 },
        {
          duration: 1.25,
          y: 0,
          autoAlpha: 1,
          ease: "back",
          overwrite: "auto"
        }
      );
    },
    onLeave: function () {
      gsap.fromTo(elem, { autoAlpha: 1 }, { autoAlpha: 0, overwrite: "auto" });
    },
    onEnterBack: function () {
      gsap.fromTo(
        elem,
        { y: -100, autoAlpha: 0 },
        {
          duration: 1.25,
          y: 0,
          autoAlpha: 1,
          ease: "back",
          overwrite: "auto"
        }
      );
    },
    onLeaveBack: function () {
      gsap.fromTo(elem, { autoAlpha: 1 }, { autoAlpha: 0, overwrite: "auto" });
    }
  });
});
</script>
                </x-app-layout>