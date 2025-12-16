<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'TALEO') }} - Microblogging Platform</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#f4f7f5] text-gray-800">

<!-- NAVBAR -->
<nav class="fixed top-0 w-full z-50 bg-white/80 backdrop-blur border-b">
    <div class="max-w-7xl mx-auto px-6 h-16 flex justify-between items-center">
        <a href="{{ url('/') }}" class="text-2xl font-bold text-[#4f6f64]">
            TALEO
        </a>

        <div class="flex items-center gap-4">
            @auth
            {{-- biar bisa masuk setelah login tanpa login --}}
                <a href="{{ Auth::user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard') }}"
                   class="px-6 py-2 bg-[#4f6f64] text-white rounded-full text-sm hover:bg-[#425e55] transition">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-[#4f6f64]">
                    Login
                </a>
                <a href="{{ route('register') }}"
                   class="px-6 py-2 bg-[#4f6f64] text-white rounded-full text-sm hover:bg-[#425e55] transition">
                    sign in
                </a>
            @endauth
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="pt-28 pb-20">
    <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-12 items-center">
        <div>
            <h1 class="text-4xl md:text-5xl font-bold text-[#2f4f46] mb-6">
                Share Your Thoughts,  
                <br class="hidden md:block">
                One Post at a Time
            </h1>

            <p class="text-gray-600 mb-8 leading-relaxed">
            TALEO adalah tempat berbagi ide dan cerita singkat dengan suasana yang tenang dan sederhana.
            </p>

            <div class="flex gap-4">
                @auth
                {{-- sama --}}
                    <a href="{{ Auth::user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard') }}"
                       class="px-8 py-3 bg-[#4f6f64] text-white rounded-full font-medium hover:bg-[#425e55] transition">
                        Go to Dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}"
                       class="px-8 py-3 bg-[#4f6f64] text-white rounded-full font-medium hover:bg-[#425e55] transition">
                        Start Writing
                    </a>
                    <a href="#features"
                       class="px-8 py-3 border border-[#4f6f64] text-[#4f6f64] rounded-full font-medium hover:bg-[#e6efe9] transition">
                        Learn More
                    </a>
                @endauth
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <img src="https://i.pinimg.com/736x/ed/d2/37/edd237d0285a0fca76710808b13a7126.jpg" class="rounded-xl">
            <img src="https://i.pinimg.com/736x/ed/d2/37/edd237d0285a0fca76710808b13a7126.jpg" class="rounded-xl">
        </div>
    </div>
</section>

<!-- FEATURED MICROPOSTS -->
<section class="max-w-7xl mx-auto px-6 py-12">
    <div class="flex justify-between items-center mb-8">
        <h2 class="text-2xl font-semibold text-[#2f4f46]">
            Keunggulan TALEO
        </h2>
        <a href="#" class="text-sm text-gray-500 hover:text-[#4f6f64]">
            Pelajari lebih lanjut
        </a>
    </div>

    <div class="grid md:grid-cols-4 gap-6">

        <!-- Keunggulan 1 -->
        <div class="bg-white rounded-2xl p-6 border">
            <h3 class="font-semibold text-[#2f4f46] mb-2">
                Fokus Tanpa Gangguan
            </h3>
            <p class="text-sm text-gray-600 leading-relaxed">
                Desain tenang dan minimalis membantu kamu menulis dengan fokus,
                tanpa distraksi yang tidak perlu.
            </p>
        </div>

        <!-- Keunggulan 2 -->
        <div class="bg-white rounded-2xl p-6 border">
            <h3 class="font-semibold text-[#2f4f46] mb-2">
                Microblogging Simpel
            </h3>
            <p class="text-sm text-gray-600 leading-relaxed">
                Tulis pemikiran singkat dengan cepat dan mudah,
                tanpa proses yang rumit.
            </p>
        </div>

        <!-- Keunggulan 3 -->
        <div class="bg-white rounded-2xl p-6 border">
            <h3 class="font-semibold text-[#2f4f46] mb-2">
                Komunitas Positif
            </h3>
            <p class="text-sm text-gray-600 leading-relaxed">
                Lingkungan yang aman dan suportif untuk berbagi ide,
                refleksi, dan cerita singkat.
            </p>
        </div>

        <!-- Keunggulan 4 -->
        <div class="bg-white rounded-2xl p-6 border">
            <h3 class="font-semibold text-[#2f4f46] mb-2">
                Privasi Terjaga
            </h3>
            <p class="text-sm text-gray-600 leading-relaxed">
                Kamu memiliki kendali penuh atas siapa yang dapat
                melihat dan berinteraksi dengan tulisanmu.
            </p>
        </div>

    </div>
</section>


<!-- LATEST STORIES -->
<section class="max-w-7xl mx-auto px-6 py-12 grid lg:grid-cols-3 gap-10">
    
    <!-- MAIN STEP -->
    {{-- <div class="lg:col-span-2">
        <img src="https://i.pinimg.com/736x/ed/d2/37/edd237d0285a0fca76710808b13a7126.jpg" class="rounded-xl mb-4">
        
        <h3 class="text-xl font-semibold mb-2">
            Mulai Perjalanan Microblogging di TALEO
        </h3>
        
        <p class="text-gray-600 text-sm leading-relaxed">
            Bergabung dengan TALEO itu mudah dan cepat. 
            Cukup daftar, verifikasi akun, dan kamu sudah bisa mulai 
            menulis serta berbagi pemikiran dengan komunitas yang tenang dan suportif.
        </p>
    </div> --}}

    <!-- STEPS -->
    <div class="space-y-6">

        <!-- STEP 1 -->
        <div class="flex gap-4">
            <img
                src="#"
                class="w-24 h-20 object-cover rounded-lg"
            >
            <div>
                <h4 class="font-medium text-sm">
                    1. Daftar Akun
                </h4>
                <p class="text-xs text-gray-500">
                    Klik <b>Register</b> dan isi data dasar seperti nama, email, dan password.
                </p>
            </div>
        </div>

        <!-- STEP 2 -->
        {{-- <div class="flex gap-4">
            <img
                src="#"
                class="w-24 h-20 object-cover rounded-lg"
            >
            <div>
                <h4 class="font-medium text-sm">
                    2. Verifikasi Email
                </h4>
                <p class="text-xs text-gray-500">
                    Cek email kamu dan klik link verifikasi untuk mengaktifkan akun.
                </p>
            </div>
        </div> --}}

        <!-- STEP 3 -->
        <div class="flex gap-4">
            <img
                src="https://i.pinimg.com/736x/ed/d2/37/edd237d0285a0fca76710808b13a7126.jpg"
                class="w-24 h-20 object-cover rounded-lg"
            >
            <div>
                <h4 class="font-medium text-sm">
                    3. Mulai Menulis
                </h4>
                <p class="text-xs text-gray-500">
                    Login ke dashboard dan mulai berbagi pemikiranmu di TALEO.
                </p>
            </div>
        </div>

    </div>
</section>


<!-- CTA -->
<section class="bg-[#e6efe9] py-20 mt-16">
    <div class="max-w-3xl mx-auto text-center px-6">
        <h2 class="text-3xl font-semibold text-[#2f4f46] mb-4">
            Start Microblogging with Purpose
        </h2>
        <p class="text-gray-600 mb-8">
            Join a calm community where short thoughts create lasting impact.
        </p>

        <a href="{{ route('register') }}"
           class="px-8 py-4 bg-[#4f6f64] text-white rounded-full hover:bg-[#425e55] transition">
            Create Your First Post
        </a>
    </div>
</section>

<!-- FOOTER -->
<footer class="bg-white border-t mt-16">
    <div class="max-w-7xl mx-auto px-6 py-10 grid md:grid-cols-4 gap-8 text-sm text-gray-500">
        <div>
            <h3 class="font-bold text-[#4f6f64] mb-2">TALEO</h3>
            <p>© {{ date('Y') }} TALEO. All rights reserved.</p>
        </div>

        <div>
            <h4 class="font-semibold mb-2">Platform</h4>
            <ul class="space-y-1">
                <li>Explore</li>
                <li>Write</li>
                <li>Community</li>
            </ul>
        </div>

        <div>
            <h4 class="font-semibold mb-2">Company</h4>
            <ul class="space-y-1">
                <li>About</li>
                <li>Contact</li>
            </ul>
        </div>

        <div>
            <li>
                <a href="{{ route('policy') }}"
                class="hover:text-[#4f6f64] transition">
                    Privacy
                </a>
            </li>

            <li>
                <a href="{{ route('terms') }}"
                class="hover:text-[#4f6f64] transition">
                    Terms
                </a>
            </li>
        </div>
    </div>
</footer>

</body>
</html>
