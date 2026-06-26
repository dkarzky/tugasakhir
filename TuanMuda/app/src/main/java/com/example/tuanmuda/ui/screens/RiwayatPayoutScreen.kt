package com.example.tuanmuda.ui.screens

import androidx.compose.foundation.layout.*
import androidx.compose.foundation.lazy.LazyColumn
import androidx.compose.foundation.lazy.items
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.draw.clip
import androidx.compose.ui.layout.ContentScale
import androidx.compose.ui.platform.LocalContext
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import androidx.compose.ui.window.Dialog
import androidx.navigation.NavController
import coil.compose.AsyncImage
import com.example.tuanmuda.data.api.RetrofitClient
import com.example.tuanmuda.data.models.PayoutData
import com.example.tuanmuda.data.models.PayoutSummary
import kotlinx.coroutines.launch

@Composable
fun RiwayatPayoutScreen(navController: NavController) {
    val context = LocalContext.current
    val coroutineScope = rememberCoroutineScope()
    var payoutData by remember { mutableStateOf<List<PayoutData>?>(null) }
    var summary by remember { mutableStateOf<PayoutSummary?>(null) }
    var isLoading by remember { mutableStateOf(true) }
    var errorMessage by remember { mutableStateOf<String?>(null) }
    var showImageDialog by remember { mutableStateOf<String?>(null) }

    LaunchedEffect(Unit) {
        coroutineScope.launch {
            try {
                val api = RetrofitClient.getClient(context)
                val response = api.getPayouts()
                if (response.isSuccessful && response.body()?.success == true) {
                    payoutData = response.body()?.data
                    summary = response.body()?.summary
                } else {
                    errorMessage = "Gagal memuat riwayat payout: ${response.message()}"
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
            text = "Riwayat Payout",
            style = MaterialTheme.typography.headlineSmall,
            fontWeight = FontWeight.Bold,
            modifier = Modifier.padding(bottom = 16.dp)
        )

        summary?.let { s ->
            Card(
                modifier = Modifier
                    .fillMaxWidth()
                    .padding(bottom = 16.dp),
                colors = CardDefaults.cardColors(containerColor = MaterialTheme.colorScheme.secondaryContainer)
            ) {
                Row(
                    modifier = Modifier.padding(16.dp).fillMaxWidth(),
                    horizontalArrangement = Arrangement.SpaceBetween
                ) {
                    Column {
                        Text("Total Ditarik", style = MaterialTheme.typography.bodyMedium)
                        Text(
                            text = formatRupiah(s.total_nominal),
                            style = MaterialTheme.typography.titleLarge,
                            fontWeight = FontWeight.Bold,
                            color = MaterialTheme.colorScheme.onSecondaryContainer
                        )
                    }
                    Column(horizontalAlignment = Alignment.End) {
                        Text("Transaksi", style = MaterialTheme.typography.bodyMedium)
                        Text(
                            text = "${s.total_transaksi} kali",
                            style = MaterialTheme.typography.titleLarge,
                            fontWeight = FontWeight.Bold
                        )
                    }
                }
            }
        }

        LazyColumn {
            payoutData?.let { list ->
                items(list) { item ->
                    PayoutItemCard(item) { imageUrl ->
                        showImageDialog = imageUrl
                    }
                }
            }
        }
    }

    if (showImageDialog != null) {
        Dialog(onDismissRequest = { showImageDialog = null }) {
            Card(
                modifier = Modifier
                    .fillMaxWidth()
                    .height(400.dp)
                    .padding(16.dp),
                shape = RoundedCornerShape(16.dp)
            ) {
                AsyncImage(
                    model = showImageDialog,
                    contentDescription = "Bukti Payout",
                    modifier = Modifier.fillMaxSize(),
                    contentScale = ContentScale.Fit
                )
            }
        }
    }
}

@Composable
fun PayoutItemCard(item: PayoutData, onImageClick: (String) -> Unit) {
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
                Text(
                    text = formatRupiah(item.nominal_payout),
                    fontWeight = FontWeight.Bold,
                    color = MaterialTheme.colorScheme.primary,
                    style = MaterialTheme.typography.titleMedium
                )
                Text(item.tanggal_bayar, style = MaterialTheme.typography.bodySmall)
            }
            if (item.bukti_url != null) {
                Button(onClick = { onImageClick(item.bukti_url) }) {
                    Text("Lihat Bukti")
                }
            } else {
                Text("Tanpa Bukti", style = MaterialTheme.typography.bodySmall)
            }
        }
    }
}
