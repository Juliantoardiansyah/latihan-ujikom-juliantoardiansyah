@extends('layouts.master')
@section('content')
<div class="container-fluid">
	<!-- OVERVIEW -->
	<div class="panel panel-headline">
		<div class="panel-heading">
			<h3 class="panel-title">Weekly Overview</h3>
			<p class="panel-subtitle">Period: Oct 14, 2016 - Oct 21, 2016</p>
		</div>

	</div>
	<!-- END OVERVIEW -->
	<div class="row">
		<div class="col-md-12">
			<!-- RECENT PURCHASES -->
			<div class="panel">
				<div class="panel-heading">
					<h3 class="panel-title">Recent Purchases</h3>
					<div class="right">
						<button type="button" class="btn-toggle-collapse"><i class="lnr lnr-chevron-up"></i></button>
						<button type="button" class="btn-remove"><i class="lnr lnr-cross"></i></button>
					</div>
				</div>
				<div class="panel-body no-padding">
					<div class="container-fluid">
					<table class="table table-striped" id="dataTable">
						<thead>
                            <h3>Simple Table
                                <a class="btn btn-primary" href="{{ route('detail_transaksi.create') }}">Tambah Data detail_transaksi</a>
                            </h3>
							<tr>
								<th>No</th>
								<th>id_transaksi</th>
								<th>id_produk</th>
								<th>jumlah</th>
								<th>subtotal</th>
								<th>aksi</th>
							</tr>
						</thead>
						<tbody>
                            @foreach ($detail_transaksi as $u)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                 <td>{{ $u->id_transaksi }}</td>
                                  <td>{{ $u->id_produk }}</td>
                                  <td>{{ $u->jumlah }}</td>
                                  <td>{{ $u->subtotal }}</td>
                                <td>
                                    <a class="btn btn-warning" href="{{ route('detail_transaksi.edit', $u->id_transaksi) }}">Edit</a>
                                    <form action="{{ route('detail_transaksi.destroy', $u->id_transaksi) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin mau hapus data ini?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                             @endforeach
                        </tbody>
					</table>
					</div>
				</div>
				<div class="panel-footer">
					<div class="row">
						<div class="col-md-6"><span class="panel-note"><i class="fa fa-clock-o"></i> Last 24 hours</span></div>
						<div class="col-md-6 text-right"><a href="#" class="btn btn-primary">View All Purchases</a></div>
					</div>
				</div>
			</div>
			<!-- END RECENT PURCHASES -->
		</div>

	</div>

</div>
<div class="card-header">
    @if (session('success'))
    <div class="alert alert-info">
        {{ session('success')}}
    </div>
    @endif
    <h3> <a class="btn btn-primary" href="{{ route('detail_transaksi.index') }}">Tambah Data</a></h3>
</div>
@endsection
