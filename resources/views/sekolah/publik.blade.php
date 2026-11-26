<div style="padding: 20px; font-family: sans-serif;">
    <h2>Profil Sekolah: {{ $sekolah->nama }}</h2>
    <p><strong>NPSN:</strong> {{ $sekolah->npsn }}</p>
    <p><strong>Jenjang:</strong> {{ $sekolah->jenjang }} ({{ $sekolah->status }})</p>
    <p><strong>Alamat:</strong> {{ $sekolah->alamat }}, Kecamatan {{ $sekolah->kecamatan }}</p>
    <br>
    <a href="javascript:history.back()">Kembali ke Peta</a>
</div>