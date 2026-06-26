package com.example.tuanmuda.data.api

import com.example.tuanmuda.data.models.*
import retrofit2.Response
import retrofit2.http.Body
import retrofit2.http.GET
import retrofit2.http.PATCH
import retrofit2.http.POST
import retrofit2.http.Query

interface ApiService {

    @POST("login")
    suspend fun login(@Body request: LoginRequest): Response<BaseResponse<LoginData>>

    @POST("logout")
    suspend fun logout(): Response<BaseResponse<Any>>

    @GET("penitip/dashboard")
    suspend fun getDashboard(): Response<BaseResponse<DashboardData>>

    @GET("penitip/payout")
    suspend fun getPayouts(
        @Query("tanggal") tanggal: String? = null,
        @Query("bulan") bulan: String? = null
    ): Response<PayoutResponse>

    @GET("penitip/riwayat-produk")
    suspend fun getRiwayatProduk(
        @Query("tanggal") tanggal: String? = null,
        @Query("bulan") bulan: String? = null
    ): Response<StokResponse>

    @GET("penitip/akun")
    suspend fun getAkun(): Response<BaseResponse<UserData>>

    @PATCH("penitip/akun")
    suspend fun updateAkun(@Body request: UpdateAkunRequest): Response<BaseResponse<UserData>>

}
