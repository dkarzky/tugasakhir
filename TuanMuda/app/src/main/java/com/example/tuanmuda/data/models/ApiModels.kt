package com.example.tuanmuda.data.models

data class BaseResponse<T>(
    val success: Boolean,
    val message: String? = null,
    val data: T? = null
)

data class LoginRequest(
    val email: String,
    val password: String,
    val device_name: String
)

data class LoginData(
    val user: UserData,
    val token: String
)

data class UserData(
    val id: Int,
    val name: String,
    val email: String
)

data class DashboardData(
    val nama_mitra: String,
    val total_qty_laku: Int,
    val saldo_akan_datang: Int,
    val total_ditarik: Int,
    val total_stok: Int,
    val laku_hari_ini: List<LakuHariIni>,
    val list_produk: List<ProdukData>,
    val list_stok_detail: List<StokDetailData>? = null
)

data class StokDetailData(
    val nama_produk: String,
    val sisa_stok: Int,
    val tanggal_kadaluarsa: String?,
    val tanggal_setor: String?,
    val status: String?
)

data class LakuHariIni(
    val nama_produk: String,
    val qty: Int,
    val tipe: String,
    val jam: String,
    val sorting: String
)

data class ProdukData(
    val nama_produk: String,
    val stok: Int,
    val terjual: Int,
    val harga_satuan: Int,
    val pendapatan: Int
)

data class PayoutSummary(
    val total_nominal: Int,
    val total_transaksi: Int
)

data class PayoutData(
    val id: Int,
    val nominal_payout: Int,
    val tanggal_bayar: String,
    val bukti_pembayaran: String?,
    val bukti_url: String?
)

data class PayoutResponse(
    val success: Boolean,
    val summary: PayoutSummary?,
    val data: List<PayoutData>?
)

data class StokSummary(
    val total_aktivitas: Int,
    val total_qty: Int,
    val total_setor: Int,
    val total_retur: Int,
    val total_terjual: Int
)

data class StokData(
    val nama_produk: String,
    val qty: Int,
    val tipe: String,
    val jam: String
)

data class StokResponse(
    val success: Boolean,
    val summary: StokSummary?,
    val data: List<StokData>?
)

data class UpdateAkunRequest(
    val name: String,
    val email: String,
    val password: String? = null,
    val password_confirmation: String? = null
)
