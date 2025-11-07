<ul class="nav">
	<li><a href="{{ route('Dashboard')}}" class="active"><i class="lnr lnr-home"></i> <span>Dashboard</span></a></li>
	<li>
		<a href="#subPages" data-toggle="collapse" class="collapsed"><i class="lnr lnr-file-empty"></i> <span>Pages</span> <i class="icon-submenu lnr lnr-chevron-left"></i></a>
		<div id="subPages" class="collapse ">
			<ul class="nav">
				<li><a href="{{ route('kasir.index') }}" class="">Kasir</a></li>
                <li><a href="{{ route('customer.index')}}" class="">Customer</a></li>
                <li><a href="{{ route('kategori.index')}}" class="">Kategori</a></li>
                <li><a href="{{ route('produk.index')}}" class="">Produk</a></li>
                <li><a href="{{ route('transaksi.index')}}" class="">Transaksi</a></li>
                <li><a href="{{ route('detail_transaksi.index')}}" class="">detail_transaksi</a></li>
				<li><a href="#" class="">Setting</a></li>
				<li><a href="#" class="">Logout</a></li>
			</ul>
		</div>
	</li>
</ul>
