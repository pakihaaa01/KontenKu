# Rancangan Pengujian: Klasifikasi Segitiga ✅

**Tujuan**: Menguji fungsi klasifikasi segitiga yang menerima tiga bilangan (int/float) dan mengembalikan tipe segitiga sesuai spesifikasi.

## Spesifikasi singkat
- Jika ada sisi <= 0 -> **Tidak Segitiga**
- Jika sisi terbesar >= penjumlahan dua sisi lainnya -> **Tidak Segitiga**
- Jika a=b=b -> **Sama Sisi**
- Jika a=b atau b=c atau a=c (tetapi tidak semua sama) -> **Sama Kaki**
- Jika kuadrat sisi terbesar = jumlah kuadrat dua sisi lainnya -> **Siku-Siku**
- Jika bukan kasus di atas dan valid -> **Segitiga Bebas**
- Untuk angka pecahan gunakan toleransi perbandingan (contoh: 2.99, 3.01, 3.00 → dianggap Sama Sisi)

## Teknik pengujian yang digunakan
1. Equivalence Partitioning
   - Negatif/zero, Degenerate (sisi terbesar >= sum others), Valid triangles
2. Boundary Value Analysis
   - Nilai tepat pada batas (misal: 2,2,4) dan sedikit di bawah batas (2,2,3.999)
3. Decision Table
   - Kombinasi kondisi untuk memetakan input ke output
4. Floating Tolerance Check
   - Membuat kasus float dekat sama untuk memastikan EPS bekerja

## Kasus Uji (mapping dari teknik di atas)
| No | Input (a,b,c) | Kategori | Ekspektasi |
|---:|---|---|---|
| 1 | (0,1,1) | Non-positive | Tidak Segitiga |
| 2 | (-1,2,2) | Negative | Tidak Segitiga |
| 3 | (1,2,3) | Degenerate | Tidak Segitiga |
| 4 | (3,3,3) | Equilateral int | Sama Sisi |
| 5 | (2.99,3.01,3.00) | Equilateral float (tol) | Sama Sisi |
| 6 | (5,5,3) | Isosceles int | Sama Kaki |
| 7 | (5.00,5.01,3.00) | Isosceles float | Sama Kaki |
| 8 | (3,4,5) | Right int | Siku-Siku |
| 9 | (1.5,2.0,2.5) | Right float | Siku-Siku |
|10 | (1,1,sqrt(2)) | Right isosceles | Siku-Siku |
|11 | (4,5,6) | Scalene | Segitiga Bebas |
|12 | (2,2,3.999) | Boundary under | Segitiga Bebas |
|13 | (2,2,4.0) | Boundary exact | Tidak Segitiga |

## Implementasi pengujian
- Menggunakan framework testing (Pest/PHPUnit) — setiap baris kasus di atas menjadi assertion di `tests/Unit/TriangleClassifierTest.php`.
- Gunakan konstanta toleransi (EPS = 0.02) untuk membandingkan float.

## Catatan desain
- Prioritas klasifikasi: check validitas -> sama sisi -> siku-siku -> sama kaki -> bebas.
- Keputusan prioritas dicatat karena beberapa tipe bisa tumpang tindih (contoh: sisi sama + pythagoras → kita laporkan `Siku-Siku`).

---

Dokumen ringkas ini mengikuti langkah-langkah pengujian (identifikasi requirement, teknik pemilihan kasus, dan mapping kasus → ekspektasi) seperti yang direkomendasikan pada "slide 25".
