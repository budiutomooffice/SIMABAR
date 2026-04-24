function generate_barcode_barang($kodebarang)
{
    $filename = 'barcode-' . $kodebarang . '.png';
    $fullpath = FCPATH . 'uploads/barcode/' . $filename;

    // generate barcode image ke $fullpath

    return $filename;
}