<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cruz de Hierro - Herrería Artística</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white font-sans">

<nav class="p-6 flex justify-between items-center border-b border-orange-600 bg-gray-900">
    <div class="flex items-center gap-2">
        
        <div class="relative w-14 h-14 flex items-center justify-center">
            <svg class="absolute transform -rotate-[45deg]" width="40" height="40" viewBox="0 0 100 100">
                <rect x="46" y="35" width="8" height="55" fill="#ea580c" rx="1" />
                <path d="M35 20 L65 20 L68 32 L32 32 Z" fill="#ea580c" />
                <path d="M32 32 L40 40 L60 40 L68 32 Z" fill="#9a3412" opacity="0.4" />
            </svg>
            <svg class="absolute transform rotate-[45deg]" width="40" height="40" viewBox="0 0 100 100">
                <rect x="46" y="35" width="8" height="55" fill="#ea580c" rx="1" />
                <path d="M35 20 L65 20 L68 32 L32 32 Z" fill="#ea580c" />
                <path d="M32 32 L40 40 L60 40 L68 32 Z" fill="#9a3412" opacity="0.4" />
            </svg>
        </div>

        <h1 class="text-3xl font-black tracking-tighter uppercase text-orange-500 px-1">
            Cruz de Hierro
        </h1>

        <div class="relative w-14 h-14 flex items-center justify-center">
            <svg class="absolute transform -rotate-[45deg]" width="40" height="40" viewBox="0 0 100 100">
                <rect x="46" y="35" width="8" height="55" fill="#ea580c" rx="1" />
                <path d="M35 20 L65 20 L68 32 L32 32 Z" fill="#ea580c" />
                <path d="M32 32 L40 40 L60 40 L68 32 Z" fill="#9a3412" opacity="0.4" />
            </svg>
            <svg class="absolute transform rotate-[45deg]" width="40" height="40" viewBox="0 0 100 100">
                <rect x="46" y="35" width="8" height="55" fill="#ea580c" rx="1" />
                <path d="M35 20 L65 20 L68 32 L32 32 Z" fill="#ea580c" />
                <path d="M32 32 L40 40 L60 40 L68 32 Z" fill="#9a3412" opacity="0.4" />
            </svg>
        </div>

    </div>

    <div class="hidden md:flex space-x-6">
        <a href="#galeria" class="text-white font-bold hover:text-orange-500 transition">Proyectos</a>
        <a href="#contacto" class="bg-orange-600 px-4 py-2 rounded text-white font-bold hover:bg-orange-700 transition">Contacto</a>
    </div>
</nav>

    <header class="relative h-[70vh] flex items-center justify-center text-center bg-black">
        <div class="z-10 px-4">
            <h2 class="text-5xl md:text-7xl font-extrabold mb-4">FORJANDO IDEAS EN <span class="text-orange-600">METAL</span></h2>
            <p class="text-xl text-gray-400 mb-8">Puertas, portones y estructuras metálicas con acabados de alta calidad.</p>
            <a href="https://wa.me/TUNUMERO" class="bg-green-600 text-white px-8 py-4 rounded-full font-bold text-lg hover:bg-green-700 transition">
                Chatear por WhatsApp
            </a>
        </div>
    </header>

    <section id="galeria" class="py-20 bg-gray-800 px-6">
        <h3 class="text-3xl font-bold text-center mb-12 italic border-b-2 border-orange-600 w-48 mx-auto">Nuestro Trabajo</h3>
        
        <<div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-6xl mx-auto">
    
    <div class="group relative overflow-hidden rounded-lg bg-gray-700 h-80">
        <img src="{{ asset('imagenes/porton1.jpeg') }}" alt="Portón Cruz de Hierro" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition duration-500">
        <div class="absolute bottom-0 p-4 bg-gradient-to-t from-black w-full">
            <p class="font-bold text-orange-500">Portones Monumentales</p>
        </div>
    </div>

    <div class="group relative overflow-hidden rounded-lg bg-gray-700 h-80">
        <img src="{{ asset('imagenes/trabajo-proceso.jpeg') }}" alt="Proceso de herrería" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition duration-500">
        <div class="absolute bottom-0 p-4 bg-gradient-to-t from-black w-full">
            <p class="font-bold text-orange-500">Detalles de Forja</p>
        </div>
    </div>

    <div class="group relative overflow-hidden rounded-lg bg-gray-700 h-80">
        <img src="{{ asset('imagenes/estructura.jpeg') }}" alt="Estructura de hierro" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition duration-500">
        <div class="absolute bottom-0 p-4 bg-gradient-to-t from-black w-full">
            <p class="font-bold text-orange-500">Estructuras Reforzadas</p>
        </div>
    </div>

</div>
    </section>

    <footer id="contacto" class="py-12 bg-black text-center border-t border-gray-800">
        <h3 class="text-2xl mb-4">¿Tienes un proyecto en mente?</h3>
        <p class="text-gray-400">📧 correo@ejemplo.com</p>
        <p class="text-gray-400">📞 +52 123 456 7890</p>
        <p class="mt-8 text-sm text-gray-600">&copy; 2024 Cruz de Hierro - Todos los derechos reservados.</p>
    </footer>

</body>
</html>