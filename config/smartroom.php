<?php

/**
 * Ambang kenyamanan ruangan: satu-satunya sumber nilai.
 * Dipakai oleh label status di Beranda, perhitungan skor, teks AI Insight, dan aturan kipas otomatis.
 */
return [
    'suhu_min' => 22.0,         // °C, di bawah ini "Terlalu dingin"
    'suhu_max' => 28.0,         // °C, di atas ini "Terlalu panas"
    'lembap_min' => 40,         // %, di bawah ini "Terlalu kering"
    'lembap_max' => 70,         // %, di atas ini "Terlalu lembap"
    'suhu_kipas_nyala' => 28.0, // °C, batas kipas otomatis yang disarankan AI Insight
];
