<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Document</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <style>
            @keyframes rise {
                0% {
                    transform: translateY(100%);
                    opacity: 0;
                }

                100% {
                    transform: translateY(0);
                    opacity: 1;
                }
            }
            @keyframes marquee {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
            }
            .animate-marquee {
            display: inline-flex;
            white-space: nowrap;
            animation: marquee 30s linear infinite;
            }
            .typewriter p, .typewriter h2 {
                overflow: hidden; /* Assure que le texte qui sort du conteneur est caché */
                border-right: 0.15em solid #facc15; /* Curseur */
                white-space: nowrap;
                animation: typing 6s steps(50, end), blink-caret 0.75s step-end infinite;
            }
            /* Animation d’écriture */
            @keyframes typing {
                from { width: 0; }
                to { width: 100%; }
            }
            /* Curseur qui clignote */
            @keyframes blink-caret {
                from, to { border-color: transparent; }
                50% { border-color: transparent}
            }
            @keyframes gradientBackground {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
            }
            .animate-bg {
            background-size: 200% 200%;
            animation: gradientBackground 8s ease infinite;
            }
            /* Couleur de sélection */
            ::selection {
            background: burlywood; /* Couleur de fond (jaune Tailwind) */
            color: #ffffff;        /* Couleur du texte sélectionné */
            }
            /* Pour Firefox */
            ::-moz-selection {
            background:burlywood;
            color: #ffffff;
            }
        </style>
        @livewireStyles
        @livewireScripts
    </head>

    <body>
        @livewire('header')
        @yield('content')
        @livewire('footer')
        @livewire('cart')

        <script>
            document.addEventListener('livewire:navigated', () => {
                const section = document.getElementById('products-section');
                if (section) {
                    section.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        </script>
    </body>

</html>
