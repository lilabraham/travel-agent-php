<?php
/**
 * Interface CrudInterface
 * * Interface ini berfungsi sebagai kontrak untuk class-class yang akan
 * memanipulasi data database (CRUD). Setiap class yang mengimplementasikan
 * interface ini WAJIB memiliki fungsi-fungsi di bawah ini.
 * * @author  Nama Kamu (Peserta Ujian)
 * @version 1.0
 * @since   2026
 */
interface CrudInterface {
    // Menampilkan data (Select)
    public function tampilData();
    
    // Menambah data (Insert)
    public function tambahData($data);
    
    // Mengedit data (Update)
    public function ubahData($id, $data);
    
    // Menghapus data (Delete)
    public function hapusData($id);
    
    // Mencari data spesifik (Search/Detail)
    public function detailData($id);
}
?>