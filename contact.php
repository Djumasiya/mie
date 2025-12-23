<?php
$status_pesan = ''; // Variabel untuk menyimpan pesan status

// 1. Cek apakah formulir telah dikirim (menggunakan nama tombol 'submit_contact')
if (isset($_POST['submit_contact'])) {
    
    // 2. Tangkap (Capture) semua data dari formulir
    // Gunakan fungsi htmlspecialchars() untuk keamanan dasar
    $nama_lengkap = htmlspecialchars($_POST['full_name']);
    $email_pengirim = htmlspecialchars($_POST['user_email']);
    $pesan_isi = htmlspecialchars($_POST['user_message']);

    // 3. (Opsional) Validasi sederhana
    if (empty($nama_lengkap) || empty($email_pengirim) || empty($pesan_isi)) {
        $status_pesan = '<p style="color: red;">Semua kolom harus diisi.</p>';
    } else {
        // --- Tempatkan Logika Utama di Sini ---
        // ... di Baris 15: } else {

        // --- Logika Pengiriman Email Sesungguhnya di Sini ---
        
        // 1. Tentukan Alamat Email Tujuan (Penerima)
        $penerima = "dijmasilya28@gmail.com"; 
        
        // 2. Tentukan Judul dan Isi Email
        $judul_email = "Pesan Kontak Baru dari " . $nama_lengkap;
        
        // Format isi pesan yang akan diterima di email Anda
        $isi_pesan_lengkap = "Detail Pengirim:\n";
        $isi_pesan_lengkap .= "Nama Lengkap: " . $nama_lengkap . "\n";
        $isi_pesan_lengkap .= "Alamat Email: " . $email_pengirim . "\n\n";
        $isi_pesan_lengkap .= "---------------------------\n";
        $isi_pesan_lengkap .= "Isi Pesan:\n" . $pesan_isi;
        
        // 3. Tentukan Header Email (Penting agar email bisa dibalas ke alamat pengirim)
        $headers = "From: " . $email_pengirim . "\r\n" .
                   "Reply-To: " . $email_pengirim . "\r\n";
        
        // 4. Jalankan Fungsi Pengiriman mail()
        $sukses_kirim = mail($penerima, $judul_email, $isi_pesan_lengkap, $headers);
        
        // 5. Tampilkan Pesan Status ke Pengguna
        if ($sukses_kirim) {
            $status_pesan = '<p style="color: green;">✅ Terima kasih, pesan Anda berhasil dikirim!</p>';
        } else {
            $status_pesan = '<p style="color: red;">❌ Maaf, pesan gagal dikirim. Silakan cek konfigurasi server.</p>';
        }
    // ... di Baris 39: }
}
?>