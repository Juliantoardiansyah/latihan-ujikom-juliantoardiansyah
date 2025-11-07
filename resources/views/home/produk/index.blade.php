@extends('layouts.master')

@section('content')
<div class="container-fluid">
	<!-- OVERVIEW -->
	<div class="panel panel-headline">
		<div class="panel-heading">
			<h3 class="panel-title">Data Produk</h3>
			<p class="panel-subtitle">Daftar seluruh produk yang tersedia</p>
		</div>
	</div>
	<!-- END OVERVIEW -->

	<div class="row">
		<div class="col-md-12">
			<!-- TABEL PRODUK -->
			<div class="panel">
				<div class="panel-heading d-flex justify-content-between align-items-center">
					<h3 class="panel-title">Daftar Produk</h3>
					<div class="right">
						<a class="btn btn-primary" href="{{ route('produk.create') }}">
							<i class="fa fa-plus"></i> Tambah Data Produk
						</a>
					</div>
				</div>

				<div class="panel-body no-padding">
					<div class="container-fluid mt-3">
						@if (session('success'))
							<div class="alert alert-success">
								{{ session('success') }}
							</div>
						@endif

						<table class="table table-striped" id="dataTable">
							<thead>
								<tr>
									<th>No</th>
									<th>ID Produk</th>
									<th>Nama Produk</th>
									<th>Ukuran</th>
									<th>Warna</th>
									<th>Harga</th>
									<th>Stok</th>
									<th>Diskon</th>
									<th>Aksi</th>
								</tr>
							</thead>
							<tbody>
								@forelse ($produk as $u)
									<tr>
										<td>{{ $loop->iteration }}</td>
										<td>{{ $u->id_produk }}</td>
										<td>{{ $u->nama_produk }}</td>
										<td>{{ $u->ukuran }}</td>
										<td>{{ $u->warna }}</td>
										<td>{{ number_format($u->harga, 0, ',', '.') }}</td>
										<td>{{ $u->stok }}</td>
										<td>{{ $u->diskon }}%</td>
										<td>
											<a class="btn btn-warning btn-sm" href="{{ route('produk.edit', $u->id_produk) }}">Edit</a>
											<form action="{{ route('produk.destroy', $u->id_produk) }}" method="POST" style="display:inline;">
												@csrf
												@method('DELETE')
												<button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin mau hapus produk ini?')">Hapus</button>
											</form>
										</td>
									</tr>
								@empty
									<tr>
										<td colspan="9" class="text-center">Belum ada data produk</td>
									</tr>
								@endforelse
							</tbody>
						</table>
					</div>
				</div>

				<div class="panel-footer">
					<div class="row">
						<div class="col-md-6">
							<span class="panel-note">
								<i class="fa fa-clock-o"></i> Terakhir diperbarui: {{ now()->format('d M Y H:i') }}
							</span>
						</div>
						<div class="col-md-6 text-right">
							<a href="#" class="btn btn-primary">Lihat Semua Produk</a>
						</div>
					</div>
				</div>
			</div>
			<!-- END TABEL PRODUK -->
		</div>
	</div>
</div>
@endsection
