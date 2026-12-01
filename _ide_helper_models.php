<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property int $transaksi_kasir_id
 * @property int $sparepart_id
 * @property string $nama_sparepart
 * @property int $harga_satuan
 * @property int $qty
 * @property int $subtotal
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Produk $sparepart
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DetailTransaksiKasir newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DetailTransaksiKasir newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DetailTransaksiKasir query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DetailTransaksiKasir whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DetailTransaksiKasir whereHargaSatuan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DetailTransaksiKasir whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DetailTransaksiKasir whereNamaSparepart($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DetailTransaksiKasir whereQty($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DetailTransaksiKasir whereSparepartId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DetailTransaksiKasir whereSubtotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DetailTransaksiKasir whereTransaksiKasirId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DetailTransaksiKasir whereUpdatedAt($value)
 */
	class DetailTransaksiKasir extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $kode
 * @property int $user_id
 * @property string $nama
 * @property string $telepon
 * @property string $alamat
 * @property string $kota
 * @property string $kode_pos
 * @property string $metode_pengiriman
 * @property string|null $kode_promo
 * @property int $subtotal
 * @property int $ongkir
 * @property int $diskon
 * @property int $total
 * @property string $status
 * @property string|null $snap_token
 * @property string|null $payment_type
 * @property \Illuminate\Support\Carbon|null $paid_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\OrderItem> $items
 * @property-read int|null $items_count
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereDiskon($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereKode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereKodePos($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereKodePromo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereKota($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereMetodePengiriman($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereOngkir($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order wherePaidAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order wherePaymentType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereSnapToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereSubtotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereTelepon($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereUserId($value)
 */
	class Order extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $order_id
 * @property int $produk_id
 * @property string $nama
 * @property int $harga
 * @property int $qty
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Order $order
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderItem query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderItem whereHarga($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderItem whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderItem whereOrderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderItem whereProdukId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderItem whereQty($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderItem whereUpdatedAt($value)
 */
	class OrderItem extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $nama_bengkel
 * @property string|null $telepon
 * @property string|null $alamat
 * @property string|null $email_bengkel
 * @property string|null $deskripsi
 * @property string|null $logo
 * @property array<array-key, mixed>|null $jam_operasional
 * @property bool $notif_email_booking
 * @property bool $notif_whatsapp
 * @property bool $auto_confirm_antrean
 * @property bool $mode_maintenance
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaturan newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaturan newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaturan query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaturan whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaturan whereAutoConfirmAntrean($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaturan whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaturan whereDeskripsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaturan whereEmailBengkel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaturan whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaturan whereJamOperasional($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaturan whereLogo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaturan whereModeMaintenance($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaturan whereNamaBengkel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaturan whereNotifEmailBooking($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaturan whereNotifWhatsapp($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaturan whereTelepon($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaturan whereUpdatedAt($value)
 */
	class Pengaturan extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $nama
 * @property string $kategori
 * @property int $harga
 * @property int $stok
 * @property string|null $deskripsi
 * @property string|null $gambar
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $status
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk whereDeskripsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk whereGambar($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk whereHarga($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk whereKategori($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk whereStok($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk whereUpdatedAt($value)
 */
	class Produk extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $nama
 * @property string $kategori
 * @property string|null $deskripsi
 * @property int $estimasi_menit
 * @property int $biaya_jasa
 * @property bool $aktif
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read string $estimasi_label
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Servis newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Servis newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Servis query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Servis whereAktif($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Servis whereBiayaJasa($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Servis whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Servis whereDeskripsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Servis whereEstimasiMenit($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Servis whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Servis whereKategori($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Servis whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Servis whereUpdatedAt($value)
 */
	class Servis extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $nomor_transaksi
 * @property string|null $nama_pembeli
 * @property string $metode_bayar
 * @property int $total
 * @property int|null $uang_dibayar
 * @property int|null $kembalian
 * @property int $admin_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $admin
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\DetailTransaksiKasir> $detail
 * @property-read int|null $detail_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransaksiKasir newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransaksiKasir newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransaksiKasir query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransaksiKasir whereAdminId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransaksiKasir whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransaksiKasir whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransaksiKasir whereKembalian($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransaksiKasir whereMetodeBayar($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransaksiKasir whereNamaPembeli($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransaksiKasir whereNomorTransaksi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransaksiKasir whereTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransaksiKasir whereUangDibayar($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransaksiKasir whereUpdatedAt($value)
 */
	class TransaksiKasir extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $foto
 * @property string|null $no_telepon
 * @property string|null $alamat
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string $phone
 * @property string $role
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereFoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereNoTelepon($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 */
	class User extends \Eloquent {}
}

