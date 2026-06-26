package com.example.tuanmuda

import android.os.Bundle
import androidx.activity.ComponentActivity
import androidx.activity.compose.setContent
import androidx.activity.enableEdgeToEdge
import androidx.compose.foundation.layout.fillMaxSize
import androidx.compose.foundation.layout.padding
import androidx.compose.material3.Scaffold
import androidx.compose.material3.Text
import androidx.compose.runtime.Composable
import androidx.compose.ui.Modifier
import androidx.compose.ui.tooling.preview.Preview
import com.example.tuanmuda.ui.theme.TuanMudaTheme

import androidx.compose.runtime.LaunchedEffect
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.remember
import com.example.tuanmuda.data.local.TokenManager
import com.example.tuanmuda.ui.navigation.AppNavigation
import com.example.tuanmuda.ui.navigation.Screen
import kotlinx.coroutines.flow.firstOrNull

class MainActivity : ComponentActivity() {
    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        enableEdgeToEdge()
        setContent {
            TuanMudaTheme {
                val tokenManager = remember { TokenManager(this) }
                val startDestination = remember { mutableStateOf<String?>(null) }

                LaunchedEffect(Unit) {
                    val token = tokenManager.tokenFlow.firstOrNull()
                    if (token.isNullOrEmpty()) {
                        startDestination.value = Screen.Login.route
                    } else {
                        startDestination.value = Screen.Home.route
                    }
                }

                startDestination.value?.let { route ->
                    AppNavigation(startDestination = route)
                }
            }
        }
    }
}