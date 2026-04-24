<!DOCTYPE html>
<html>
<head>
	<title>aplikasi produk barang</title>
</head>
<body>
	<h1>ini adalah daftar produk ini halaman apa ?</h1>
	<table border="1">
		<tr>
			<th>Nama</th>
			<th>Harga Barang</th>
			<th>Stok Barang</th>
		</tr>
		<?php foreach($produk as $u){ ?>
		<tr>
			<td><?php echo $u->namabarang ?></td>
			<td><?php echo $u->harga ?></td>
			<td><?php echo $u->stok ?></td>
		</tr>
		<?php } ?>
	</table>
</body>
</html>