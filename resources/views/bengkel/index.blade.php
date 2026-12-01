<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Bengkel - Rental Mobil</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <!-- HEADER -->
    @include('layouts.header')

    <!-- SIDEBAR -->
    @include('layouts.sidebar')

    <main class="main-content">


        <!-- SUCCESS MESSAGE -->
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- ERROR MESSAGE -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Terjadi kesalahan:</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- DATA BENGKEL -->
        <section class="armada-container">

            <div class="armada-header">
                <div>
                    <h1>Daftar Bengkel</h1>
                    <p>Data bengkel yang tersimpan di database RentalMobil.</p>
                </div>

                <a href="{{ route('bengkel.create') }}" class="btn btn-primary">
                    + Tambah Bengkel
                </a>
            </div>

            <!-- TABLE -->
            <div class="table-wrapper">

                <table class="armada-table">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Bengkel</th>
                            <th>Lokasi</th>
                            <th>Kontak</th>
                            <th>Jenis Layanan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($bengkels as $bengkel)
                            <tr>
                                <td>{{ $bengkel->id_bengkel }}</td>

                                <td>
                                    <strong>{{ $bengkel->nama_bengkel }}</strong>
                                </td>

                                <td>
                                    {{ $bengkel->lokasi ?: '-' }}
                                </td>

                                <td>
                                    {{ $bengkel->kontak ?: '-' }}
                                </td>

                                <td>
                                    {{ $bengkel->jenis_layanan ?: '-' }}
                                </td>

                                <td>
                                    <div class="aksi">

                                        <a href="{{ route('bengkel.edit', $bengkel->id_bengkel) }}"
                                            class="btn btn-edit">
                                            Edit
                                        </a>

                                        <form class="delete-form"
                                            action="{{ route('bengkel.destroy', $bengkel->id_bengkel) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data bengkel ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-delete">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="empty-data">
                                    Belum ada data bengkel.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

    </main>

    <!-- BOOTSTRAP JAVASCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>