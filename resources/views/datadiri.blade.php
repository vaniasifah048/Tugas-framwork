<body>
    @include('layouts.header')

    <h2 style="text-align: center">Selamat Datang dihalaman datadiri</h2>
    <p style="text-align: center">Perkenalkan, nama saya Vania Sifah. Saya adalah seseorang yang senang belajar hal baru dan mencoba berbagai pengalaman yang bermanfaat</p>
    <p style="text-align: center">Melalui halaman ini, saya ingin berbagi sedikit tentang latar belakang saya, apa yang saya sukai, serta hal-hal yang membentuk perjalanan saya hingga sekarang</p>

    <div class="profile-container">
    <img src="{{ asset('images/image.png') }}" alt="Foto Profil">
</div>

    @include('layouts.footer')
</body>