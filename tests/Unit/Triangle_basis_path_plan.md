# Rancangan Pengujian — Basis Path untuk `TriangleClassifier` ✅

**Tujuan**: Mengikuti langkah pada slide: buat flow graph, hitung cyclomatic complexity, tentukan basis set jalur independen, dan susun test case yang memaksa eksekusi setiap jalur.

---

## 1) Flow graph (ringkasan struktur keputusan)

Langkah utama dalam metode `classify(a,b,c)`:

1. Check D1: apakah ada sisi <= 0?  -> **Ya**: return `Tidak Segitiga`
2. Urutkan sisi → x <= y <= z
3. Check D2: apakah z >= x + y ? -> **Ya**: return `Tidak Segitiga` (degenerate)
4. Hitung flag equality: eqAB, eqBC, eqAC (dengan toleransi EPS)
5. Check D3: apakah eqAB && eqBC && eqAC ? -> **Ya**: return `Sama Sisi`
6. Check D4: apakah |z^2 - (x^2+y^2)| <= EPS ? -> **Ya**: return `Siku-Siku`
7. Check D5: apakah eqAB || eqBC || eqAC ? -> **Ya**: return `Sama Kaki`
8. Jika tidak ada yang memenuhi -> return `Segitiga Bebas`

(Ini adalah flow graph logis. Untuk basis-path testing, setiap keputusan sederhana (perbandingan) dihitung sebagai kondisi tersendiri.)

---

## 2) Cyclomatic complexity (V(G))

Hitung jumlah *simple conditions* + 1 (slide / basis path rule):
- D1: (a<=0) OR (b<=0) OR (c<=0) → 3 simple conditions
- D2: (z >= x + y) → 1
- D3: eqAB && eqBC && eqAC → 3
- D4: (abs(z^2 - (x^2+y^2)) <= EPS) → 1
- D5: eqAB || eqBC || eqAC → 3

Total simple conditions = 3 + 1 + 3 + 1 + 3 = **11**

Jadi V(G) = 11 + 1 = **12** (diperlukan 12 path independen untuk menutup semua kondisi sederhana).

> Catatan: ini adalah penghitungan menurut aturan "count simple conditions" pada slide. Jika Anda menggunakan cara lain (mis. treat compound as 1), V(G) bisa berbeda; saya memilih aturan slide untuk latihan basis-path.

---

## 3) Basis set jalur independen (12 jalur yang diambil sebagai target)

Berikut 12 jalur independen (ditulis sebagai urutan keputusan → outcome):

1. D1=Y (non-positive) → `Tidak Segitiga`
2. D1=N, D2=Y (degenerate) → `Tidak Segitiga`
3. D1=N, D2=N, D3=Y (semua sama) → `Sama Sisi`
4. D1=N, D2=N, D3=N, D4=Y (pythagoras true) → `Siku-Siku`
5. D1=N, D2=N, D3=N, D4=N, D5=Y (some pair equal) → `Sama Kaki`
6. D1=N, D2=N, D3=N, D4=N, D5=N → `Segitiga Bebas`
7. Equilateral kasus float (EPS triggers equality) → `Sama Sisi`
8. Right float (toleransi pada pythagoras) → `Siku-Siku`
9. Right + isosceles (contoh 1,1,sqrt(2)) -> `Siku-Siku` (prioritas pythagoras)
10. Unordered inputs (memastikan sort tidak mengubah hasil) → `Sama Kaki` atau lainnya sesuai kasus
11. Boundary: slightly less than degenerate (mis. 2,2,3.999) → bukan degenerate (Sama Kaki)
12. Boundary exact degenerate (2,2,4.0) → `Tidak Segitiga`

---

## 4) Test cases (memaksa setiap jalur) — tabel ringkas

| No | Input (a,b,c) | Tujuan / Branch | Ekspektasi |
|---:|---|---|---|
| 1 | (0,1,1) | D1=Y (non-positive) | `Tidak Segitiga` |
| 2 | (1,1,2) | D1=N, D2=Y (degenerate) | `Tidak Segitiga` |
| 3 | (3,3,3) | D3=Y (equilateral integer) | `Sama Sisi` |
| 4 | (2.99,3.01,3.00) | D3=Y (equilateral float, EPS) | `Sama Sisi` |
| 5 | (3,4,5) | D4=Y (pythagoras integer) | `Siku-Siku` |
| 6 | (1.5,2.0,2.5) | D4=Y (pythagoras float) | `Siku-Siku` |
| 7 | (1,1,sqrt(2)) | right+isosceles (priority Siku-Siku) | `Siku-Siku` |
| 8 | (5,5,3) | D5=Y (isosceles int) | `Sama Kaki` |
| 9 | (5,3,5) | unordered -> isosceles | `Sama Kaki` |
|10 | (4,5,6) | all different, valid | `Segitiga Bebas` |
|11 | (2.0,2.0,3.999) | boundary just below degenerate | `Sama Kaki` |
|12 | (2.0,2.0,4.0) | exact degenerate | `Tidak Segitiga` |

> Semua kasus di atas memetakan ke 12 jalur independen yang dihitung dari V(G)=12.

---

## 5) Mapping ke implementasi tes saat ini

File: `tests/Unit/TriangleClassifierTest.php` sudah mengandung sebagian besar kasus di atas (non-positive, degenerate, equilateral int/float, isosceles, right int/float, right isosceles, scalene, unordered, boundary ~ and exact). Artinya _basis set_ yang direkomendasikan sudah ter-cover oleh suite sekarang.

Jika Anda ingin verifikasi formal, saya dapat:
- Menambahkan satu test tambahan per jalur yang belum eksplisit disebutkan (jika ada), atau
- Menjalankan coverage (Xdebug/pcov) untuk memastikan setiap kondisi dieksekusi.

---

## 6) Prioritas & Kriteria "Good Test" (dari slide)

- Utamakan test yang *paling mungkin* menemukan bug (boundary, float tolerances, degenerate, and right checks). ✅
- Hindari redundansi: pilih kasus yang **menyentuh banyak keputusan** tanpa mengulang cek yang sama berkali-kali.
- Pastikan tests tetap sederhana dan mudah dipahami.

---

## 7) Rekomendasi langkah selanjutnya

- Jalankan tool coverage (pcov/xdebug) dan pastikan semua kondisi (simple comparisons) tercakup.
- Jika coverage menunjukkan celah, tambahkan test-case yang sesuai (mis. kombinasi kondisi khusus atau nilai ekstrem).
- Dokumentasikan keputusan tolerance (EPS = 0.02) di README atau komentar fungsi agar tim tes sepemahaman.

---

File ini mengikuti langkah-langkah pada slide: flow graph → hitung cyclomatic complexity → tentukan basis paths → susun test cases yang memaksa eksekusi tiap path.

Jika mau, saya bisa:
- Menambah test-case yang masih kurang secara otomatis ke `TriangleClassifierTest.php`, atau
- Menjalankan dan melaporkan coverage detail.

Mau saya lanjut mana? 🔧