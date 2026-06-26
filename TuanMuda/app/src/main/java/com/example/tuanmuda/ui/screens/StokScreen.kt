package com.example.tuanmuda.ui.screens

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
import com.example.tuanmuda.data.models.StokData
import com.example.tuanmuda.data.models.StokSummary
import kotlinx.coroutines.launch

@Composable
fun StokScreen(navController: NavController) {
    val context = LocalContext.current
    val coroutineScope = rememberCoroutineScope()
    var stokData by remember { mutableStateOf<List<StokData>?>(null) }
    var summary by remember { mutableStateOf<StokSummary?>(null) }
    var isLoading by remember { mutableStateOf(true) }
    var errorMessage by remember { mutableStateOf<String?>(null) }

    LaunchedEffect(Unit) {
        coroutineScope.launch {
            try {
                val api = RetrofitClient.getClient(context)
                val response = api.getRiwayatProduk()
                if (response.isSuccessful && response.body()?.success == true) {
                    stokData = response.body()?.data
                    summary = response.body()?.summary
                } else {
                    errorMessage = "Gagal memuat data stok: ${response.message()}"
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

    Column(
        modifier = Modifier
            .fillMaxSize()
            .padding(16.dp)
    ) {
        Text(
            text = "Riwayat Stok & Penjualan",
            style = MaterialTheme.typography.headlineSmall,
            fontWeight = FontWeight.Bold,
            modifier = Modifier.padding(bottom = 16.dp)
        )

        summary?.let { s ->
            Row(
                modifier = Modifier
                    .fillMaxWidth()
                    .padding(bottom = 16.dp),
                horizontalArrangement = Arrangement.spacedBy(8.dp)
            ) {
                Card(
                    modifier = Modifier.weight(1f),
                    colors = CardDefaults.cardColors(
                        containerColor = MaterialTheme.colorScheme.primaryContainer,
                        contentColor = MaterialTheme.colorScheme.onPrimaryContainer
                    )
                ) {
                    Column(modifier = Modifier.padding(12.dp)) {
                        Text("Setor", style = MaterialTheme.typography.bodySmall)
                        Text("${s.total_setor} pcs", fontWeight = FontWeight.Bold)
                    }
                }
                Card(
                    modifier = Modifier.weight(1f),
                    colors = CardDefaults.cardColors(
                        containerColor = MaterialTheme.colorScheme.primaryContainer,
                        contentColor = MaterialTheme.colorScheme.onPrimaryContainer
                    )
                ) {
                    Column(modifier = Modifier.padding(12.dp)) {
                        Text("Terjual", style = MaterialTheme.typography.bodySmall)
                        Text("${s.total_terjual} pcs", fontWeight = FontWeight.Bold)
                    }
                }
                Card(
                    modifier = Modifier.weight(1f),
                    colors = CardDefaults.cardColors(
                        containerColor = MaterialTheme.colorScheme.primaryContainer,
                        contentColor = MaterialTheme.colorScheme.onPrimaryContainer
                    )
                ) {
                    Column(modifier = Modifier.padding(12.dp)) {
                        Text("Retur", style = MaterialTheme.typography.bodySmall)
                        Text("${s.total_retur} pcs", fontWeight = FontWeight.Bold)
                    }
                }
            }
        }

        LazyColumn {
            stokData?.let { list ->
                items(list) { item ->
                    StokItemCard(item)
                }
            }
        }
    }
}

@Composable
fun StokItemCard(item: StokData) {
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
                Text(item.nama_produk, fontWeight = FontWeight.Bold)
                Text("Jam: ${item.jam}", style = MaterialTheme.typography.bodySmall)
            }
            Column(horizontalAlignment = Alignment.End) {
                Text(
                    text = "${item.qty} pcs",
                    fontWeight = FontWeight.Bold
                )
                Text(
                    text = item.tipe.uppercase(),
                    style = MaterialTheme.typography.labelSmall,
                    color = when (item.tipe) {
                        "setor" -> Color(0xFF81C784) // Lighter Green
                        "terjual" -> Color(0xFF64B5F6) // Lighter Blue
                        else -> Color(0xFFFFB4AB) // Lighter Red
                    }
                )
            }
        }
    }
}
