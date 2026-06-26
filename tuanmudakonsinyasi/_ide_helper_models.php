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
 * @property int $penitip_id
 * @property int $total_item_terjual
 * @property float $nominal_payout
 * @property string $metode_bayar
 * @property string|null $bukti_bayar
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $penitip
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payout newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payout newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payout query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payout whereBuktiBayar($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payout whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payout whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payout whereMetodeBayar($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payout whereNominalPayout($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payout wherePenitipId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payout whereTotalItemTerjual($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Payout whereUpdatedAt($value)
 */
	class Payout extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int|null $penitip_id
 * @property string $nama_produk
 * @property int $harga
 * @property int $komisi_persen
 * @property int $komisi
 * @property int $user_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int $harga_beli
 * @property-read mixed $total_stok
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StokHistory> $stokHistories
 * @property-read int|null $stok_histories_count
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk whereHarga($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk whereHargaBeli($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk whereKomisi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk whereKomisiPersen($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk whereNamaProduk($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk wherePenitipId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Produk whereUserId($value)
 */
	class Produk extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $produk_id
 * @property int $jumlah
 * @property string $tipe
 * @property string|null $keterangan
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Produk $produk
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StokHistory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StokHistory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StokHistory query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StokHistory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StokHistory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StokHistory whereJumlah($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StokHistory whereKeterangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StokHistory whereProdukId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StokHistory whereTipe($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StokHistory whereUpdatedAt($value)
 */
	class StokHistory extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $kode_transaksi
 * @property int $total_harga
 * @property int $bayar
 * @property int $kembalian
 * @property string $metode_pembayaran
 * @property int $user_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TransaksiDetail> $details
 * @property-read int|null $details_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaksi newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaksi newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaksi query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaksi whereBayar($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaksi whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaksi whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaksi whereKembalian($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaksi whereKodeTransaksi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaksi whereMetodePembayaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaksi whereTotalHarga($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaksi whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaksi whereUserId($value)
 */
	class Transaksi extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $transaksi_id
 * @property int|null $payout_id
 * @property int $produk_id
 * @property int $jumlah
 * @property int $harga_satuan
 * @property int $subtotal
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Produk $produk
 * @property-read \App\Models\Transaksi $transaksi
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransaksiDetail newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransaksiDetail newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransaksiDetail query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransaksiDetail whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransaksiDetail whereHargaSatuan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransaksiDetail whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransaksiDetail whereJumlah($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransaksiDetail wherePayoutId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransaksiDetail whereProdukId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransaksiDetail whereSubtotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransaksiDetail whereTransaksiId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TransaksiDetail whereUpdatedAt($value)
 */
	class TransaksiDetail extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string $role
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Produk> $produks
 * @property-read int|null $produks_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 */
	class User extends \Eloquent {}
}

