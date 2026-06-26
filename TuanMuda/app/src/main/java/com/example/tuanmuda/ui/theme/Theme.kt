package com.example.tuanmuda.ui.theme

import android.app.Activity
import android.os.Build
import androidx.compose.foundation.isSystemInDarkTheme
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.darkColorScheme
import androidx.compose.material3.dynamicDarkColorScheme
import androidx.compose.material3.dynamicLightColorScheme
import androidx.compose.material3.lightColorScheme
import androidx.compose.runtime.Composable
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.platform.LocalContext

private val DarkColorScheme = darkColorScheme(
    primary = WebLightBrown,
    secondary = WebDimBrown,
    tertiary = WebBgLight,
    background = WebDarkBrown,
    surface = WebDarkBrown,
    onPrimary = WebTextBrown,
    onSecondary = WebTextBrown,
    onTertiary = WebTextBrown,
    onBackground = WebLightBrown,
    onSurface = WebLightBrown
)

private val LightColorScheme = lightColorScheme(
    primary = WebDarkBrown,
    secondary = WebTextBrown,
    tertiary = WebDimBrown,
    background = Color.White,
    onBackground = WebTextBrown,
    surface = Color.White,
    onSurface = WebTextBrown,
    primaryContainer = WebDarkBrown,
    onPrimaryContainer = Color.White,
    secondaryContainer = WebDarkBrown,
    onSecondaryContainer = Color.White,
    surfaceVariant = WebDarkBrown,
    onSurfaceVariant = Color.White
)

@Composable
fun TuanMudaTheme(
    darkTheme: Boolean = false,
    dynamicColor: Boolean = false,
    content: @Composable () -> Unit
) {
    // Memaksa tema selalu menggunakan LightColorScheme (Background Putih, Card Coklat)
    val colorScheme = LightColorScheme

    MaterialTheme(
        colorScheme = colorScheme,
        typography = Typography,
        content = content
    )
}