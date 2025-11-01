<body>
    @include('layouts.header')

<div class="container mt-5"> 
    <form action="{{ route('kontak.kirim')}}" method="POST">
        @csrf
        <div class="=mb-6">
            <label for="nama" class="form-label">Nama:</label>
            <input type="text" class="form-control" id="nama" name="nama" required>
        </div>
        <div class="mb-6">
            <label for="email" class="form-label">Email:</label>
            <input type="text" class="form-control" id="email" name="email" required>
        </div>
        <div class="mb-6">
            <label for="subjek" class="form-label">No. HP:</label>
            <input type="text" class="form-control" id="subjek" name="subjek" required>
        </div class="mb-6">
        <label for="pesan" class="form-label">Pesan:</label>
        <textarea class="form-control" id="pesan" name="pesan" rows="4" required></textarea>
        <div>
            <button type="submit" class="btn btn-primary"></button>
        
    </form>
</body>