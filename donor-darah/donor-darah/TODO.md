# Complete Fix Plan - PROGRESS

## 🚨 Critical Errors
- [x] 1. **Create `RiwayatDonorController.php`** — File missing, now created with full CRUD methods
- [x] 2. **Fix `DonorController@show`** — Removed `->delete()` bug. Now properly reads riwayat instead of deleting
- [x] 3. **Fix `StokDarahController@index`** — Now passes `$stocks` variable to view
- [x] 4. **Fix `StokDarahController@store`** — Changed `$validated['bags_quantity']` to `$validated['jumlah_kantong']`, `lokasi` → `location`
- [x] 5. **Fix `landing.blade.php`** — Changed `$stock->bags_quantity` to `$stock->jumlah_kantong`

## ⚠️ Serious Issues
- [x] 6. **Fixed `StokDarah` Model** — Changed `bags_quantity` to `jumlah_kantong` in fillable
- [x] 7. **Fixed migration `donors_table`** — Added `$table->id()` as primary key
- [x] 8. **Fixed `BloodStockSeeder`** — Uses `StokDarah` model, `location` field, correct syntax
- [x] 9. **Fixed view `stok-darah/edit.blade.php`** — Matches controller's `$stokDarah` variable
- [x] 10. **Fixed view `stok-darah/show.blade.php`** — Matches controller's `$stokDarah` variable
- [x] 11. **Fixed view `riwayat-donor/`** — Split into proper `index.blade.php` (with No column + null safety) and `create.blade.php` (form)
- [x] 12. **Fix `DatabaseSeeder`** — Changed `lokasi` → `location`

## 🔧 Minor Fixes
- [x] 13. **Fixed `DonorController@destroy`** — Fixed relation name from `riwayatDonor` to `riwayatDonors`
- [x] 14. **Fixed `StokDarahController@store` and `update`** — Validation uses `location` not `lokasi`
- [ ] 15. **Run `php artisan migrate:fresh --seed` and `npm run build`** to verify

## 🆕 Additional Fixes (Post-Review)
- [x] 16. **Added `registerDonor()` method in `DonorController`** — For dashboard jadwal donor form submission
- [x] 17. **Created `riwayat-donor/show.blade.php`** — Detail view for RiwayatDonor
- [x] 18. **Created `riwayat-donor/edit.blade.php`** — Edit form for RiwayatDonor with donor select dropdown
- [x] 19. **Fixed `jumlah_darah` inconsistency** — Removed redundant "ml" suffix from index view, added `getJumlahDarahMlAttribute()` for alternative accessor

