package com.example.tuanmuda.ui.screens

import androidx.compose.foundation.background
import androidx.compose.foundation.layout.*
import androidx.compose.foundation.lazy.LazyColumn
import androidx.compose.foundation.lazy.items
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.platform.LocalContext
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import androidx.navigation.NavController
import com.example.tuanmuda.data.api.RetrofitClient
import com.example.tuanmuda.data.models.DashboardData
import com.example.tuanmuda.data.models.ProdukData
import kotlinx.coroutines.launch
import java.text.NumberFormat
import java.util.*

@Composable
fun HomeScreen(navController: NavController) {
    val context = LocalContext.current
    val coroutineScope = rememberCoroutineScope()
    var dashboardData by remember { mutableStateOf<DashboardData?>(null) }
    var isLoading by remember { mutableStateOf(true) }
    var errorMessage by remember { mutableStateOf<String?>(null) }

    LaunchedEffect(Unit) {
        coroutineScope.launch {
            try {
                val api = RetrofitClient.getClient(context)
                val response = api.getDashboard()
                if (response.isSuccessful && response.body()?.success == true) {
                    dashboardData = response.body()?.data
                } else {
                    errorMessage = "Gagal memuat data: ${response.message()}"
                }
            } catch (e: Exception) {
                errorMessage = "Error: ${e.message}"
            } finally {
                isLoading = false
            }
        }
    }

    if (isLoading) {
        Box(modifier = Modifier.fillMaxSize(), contentAlignment = Alignment.Center) {
            CircularProgressIndicator()
        }
        return
    }

    if (errorMessage != null) {
        Box(modifier = Modifier.fillMaxSize(), contentAlignment = Alignment.Center) {
            Text(errorMessage!!, color = MaterialTheme.colorScheme.error)
        }
        return
    }

    dashboardData?.let { data ->
        LazyColumn(
            modifier = Modifier
                .fillMaxSize()
                .padding(16.dp)
        ) {
            item {
                Text(
                    text = "Halo, ${data.nama_mitra}",
                    style = MaterialTheme.typography.headlineSmall,
                    fontWeight = FontWeight.Bold,
                    modifier = Modifier.padding(bottom = 16.dp)
                )

                Card(
                    modifier = Modifier
                        .fillMaxWidth()
                        .padding(bottom = 16.dp),
                    colors = CardDefaults.cardColors(containerColor = MaterialTheme.colorScheme.primaryContainer)
                ) {
                    Column(modifier = Modifier.padding(16.dp)) {
                        Text("Saldo Akan Datang", style = MaterialTheme.typography.titleMedium)
                        Text(
                            text = formatRupiah(data.saldo_akan_datang),
                            style = MaterialTheme.typography.headlineMedium,
                            fontWeight = FontWeight.Bold,
                            color = MaterialTheme.colorScheme.onPrimaryContainer
                        )
                    }
                }

                Row(
                    modifier = Modifier
                        .fillMaxWidth()
                        .padding(bottom = 24.dp),
                    horizontalArrangement = Arrangement.spacedBy(8.dp)
                ) {
                    Card(
                        modifier = Modifier.weight(1f),
                        colors = CardDefaults.cardColors(
                            containerColor = MaterialTheme.colorScheme.primaryContainer,
                            contentColor = MaterialTheme.colorScheme.onPrimaryContainer
                        )
                    ) {
                        Column(modifier = Modifier.padding(16.dp)) {
                            Text("Total Ditarik", style = MaterialTheme.typography.bodySmall)
                            Text(formatRupiah(data.total_ditarik), fontWeight = FontWeight.Bold)
                        }
                    }
                    Card(
                        modifier = Modifier.weight(1f),
                        colors = CardDefaults.cardColors(
                            containerColor = MaterialTheme.colorScheme.primaryContainer,
                            contentColor = MaterialTheme.colorScheme.onPrimaryContainer
                        )
                    ) {
                        Column(modifier = Modifier.padding(16.dp)) {
                            Text("Produk Terjual", style = MaterialTheme.typography.bodySmall)
                            Text("${data.total_qty_laku} pcs", fontWeight = FontWeight.Bold)
                        }
                    }
                }

                Text(
                    text = "Detail Stok Tersedia",
                    style = MaterialTheme.typography.titleMedium,
                    fontWeight = FontWeight.Bold,
                    modifier = Modifier.padding(bottom = 8.dp, top = 16.dp)
                )
            }

            data.list_stok_detail?.let { detailList ->
                if (detailList.isEmpty()) {
                    item {
                        Text("Tidak ada stok tersedia.", style = MaterialTheme.typography.bodyMedium, modifier = Modifier.padding(bottom = 16.dp))
                    }
                } else {
                    items(detailList) { stok ->
                        StokDetailItemCard(stok)
                    }
                }
            }

            item {
                Text(
                    text = "Pendapatan per Produk",
                    style = MaterialTheme.typography.titleMedium,
                    fontWeight = FontWeight.Bold,
                    modifier = Modifier.padding(bottom = 8.dp, top = 16.dp)
                )
            }

            items(data.list_produk) { produk ->
                ProdukItemCard(produk)
            }
        }
    }
}

@Composable
fun StokDetailItemCard(stok: com.example.tuanmuda.data.models.StokDetailData) {
    Card(
        modifier = Modifier
            .fillMaxWidth()
            .padding(vertical = 4.dp),
        colors = CardDefaults.cardColors(containerColor = MaterialTheme.colorScheme.secondaryContainer)
    ) {
        Row(
            modifier = Modifier
                .fillMaxWidth()
                .padding(16.dp),
            horizontalArrangement = Arrangement.SpaceBetween,
            verticalAlignment = Alignment.CenterVertically
        ) {
            Column {
                Text(stok.nama_produk, fontWeight = FontWeight.Bold)
                if (stok.tanggal_setor != null) {
                    Text("Setor: ${stok.tanggal_setor}", style = MaterialTheme.typography.bodySmall)
                }
                if (stok.tanggal_kadaluarsa != null) {
                    Text("Expired: ${stok.tanggal_kadaluarsa}", style = MaterialTheme.typography.bodySmall)
                }
                if (stok.status != null) {
                    Text(
                        text = "Status: ${stok.status}",
                        style = MaterialTheme.typography.labelSmall,
                        color = when (stok.status) {
                            "Aktif" -> Color(0xFF81C784)
                            "Segera Kadaluarsa" -> Color(0xFFFFB74D) // Lighter Orange
                            "Kosong" -> Color.LightGray
                            else -> Color(0xFFFFB4AB) // Light Red
                        }
                    )
                }
            }
            Text(
                text = if (stok.sisa_stok > 0) "${stok.sisa_stok} pcs" else "Kosong",
                fontWeight = FontWeight.Bold,
                color = MaterialTheme.colorScheme.onSecondaryContainer
            )
        }
    }
}

@Composable
fun ProdukItemCard(produk: ProdukData) {
    Card(
        modifier = Modifier
            .fillMaxWidth()
            .padding(vertical = 4.dp),
        colors = CardDefaults.cardColors(containerColor = MaterialTheme.colorScheme.surfaceVariant)
    ) {
        Row(
            modifier = Modifier
                .fillMaxWidth()
                .padding(16.dp),
            horizontalArrangement = Arrangement.SpaceBetween,
            verticalAlignment = Alignment.CenterVertically
        ) {
            Column {
                Text(produk.nama_produk, fontWeight = FontWeight.Bold)
                Text("Terjual: ${produk.terjual} pcs", style = MaterialTheme.typography.bodySmall)
                Text("Modal: ${formatRupiah(produk.harga_satuan)}", style = MaterialTheme.typography.bodySmall)
            }
            Text(
                text = formatRupiah(produk.pendapatan),
                fontWeight = FontWeight.Bold,
                color = MaterialTheme.colorScheme.onSurfaceVariant
            )
        }
    }
}

fun formatRupiah(amount: Int): String {
    val localeID = Locale("in", "ID")
    val formatRupiah = NumberFormat.getCurrencyInstance(localeID)
    return formatRupiah.format(amount).replace("Rp", "Rp ").substringBefore(",")
}
