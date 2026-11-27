<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Catálogo exportado de la base existente.
 */
class PermissionRoleTableSeeder extends Seeder
{
    public function run()
    {
        if (DB::table('permission_role')->exists()) {
            return;
        }

        foreach (array_chunk(array (
  0 => 
  array (
    'permission_id' => 1,
    'role_id' => 10,
  ),
  1 => 
  array (
    'permission_id' => 2,
    'role_id' => 10,
  ),
  2 => 
  array (
    'permission_id' => 3,
    'role_id' => 10,
  ),
  3 => 
  array (
    'permission_id' => 4,
    'role_id' => 10,
  ),
  4 => 
  array (
    'permission_id' => 5,
    'role_id' => 10,
  ),
  5 => 
  array (
    'permission_id' => 6,
    'role_id' => 10,
  ),
  6 => 
  array (
    'permission_id' => 7,
    'role_id' => 10,
  ),
  7 => 
  array (
    'permission_id' => 8,
    'role_id' => 10,
  ),
  8 => 
  array (
    'permission_id' => 9,
    'role_id' => 10,
  ),
  9 => 
  array (
    'permission_id' => 10,
    'role_id' => 10,
  ),
  10 => 
  array (
    'permission_id' => 11,
    'role_id' => 10,
  ),
  11 => 
  array (
    'permission_id' => 12,
    'role_id' => 10,
  ),
  12 => 
  array (
    'permission_id' => 13,
    'role_id' => 10,
  ),
  13 => 
  array (
    'permission_id' => 14,
    'role_id' => 10,
  ),
  14 => 
  array (
    'permission_id' => 15,
    'role_id' => 10,
  ),
  15 => 
  array (
    'permission_id' => 16,
    'role_id' => 10,
  ),
  16 => 
  array (
    'permission_id' => 17,
    'role_id' => 10,
  ),
  17 => 
  array (
    'permission_id' => 18,
    'role_id' => 10,
  ),
  18 => 
  array (
    'permission_id' => 19,
    'role_id' => 10,
  ),
  19 => 
  array (
    'permission_id' => 20,
    'role_id' => 10,
  ),
  20 => 
  array (
    'permission_id' => 21,
    'role_id' => 10,
  ),
  21 => 
  array (
    'permission_id' => 22,
    'role_id' => 10,
  ),
  22 => 
  array (
    'permission_id' => 23,
    'role_id' => 10,
  ),
  23 => 
  array (
    'permission_id' => 24,
    'role_id' => 10,
  ),
  24 => 
  array (
    'permission_id' => 25,
    'role_id' => 10,
  ),
  25 => 
  array (
    'permission_id' => 26,
    'role_id' => 10,
  ),
  26 => 
  array (
    'permission_id' => 27,
    'role_id' => 10,
  ),
  27 => 
  array (
    'permission_id' => 28,
    'role_id' => 10,
  ),
  28 => 
  array (
    'permission_id' => 29,
    'role_id' => 10,
  ),
  29 => 
  array (
    'permission_id' => 30,
    'role_id' => 10,
  ),
  30 => 
  array (
    'permission_id' => 31,
    'role_id' => 10,
  ),
  31 => 
  array (
    'permission_id' => 32,
    'role_id' => 10,
  ),
  32 => 
  array (
    'permission_id' => 33,
    'role_id' => 10,
  ),
  33 => 
  array (
    'permission_id' => 34,
    'role_id' => 10,
  ),
  34 => 
  array (
    'permission_id' => 35,
    'role_id' => 10,
  ),
  35 => 
  array (
    'permission_id' => 36,
    'role_id' => 10,
  ),
  36 => 
  array (
    'permission_id' => 37,
    'role_id' => 10,
  ),
  37 => 
  array (
    'permission_id' => 38,
    'role_id' => 10,
  ),
  38 => 
  array (
    'permission_id' => 39,
    'role_id' => 10,
  ),
  39 => 
  array (
    'permission_id' => 40,
    'role_id' => 10,
  ),
  40 => 
  array (
    'permission_id' => 41,
    'role_id' => 10,
  ),
  41 => 
  array (
    'permission_id' => 44,
    'role_id' => 10,
  ),
  42 => 
  array (
    'permission_id' => 45,
    'role_id' => 10,
  ),
  43 => 
  array (
    'permission_id' => 46,
    'role_id' => 10,
  ),
  44 => 
  array (
    'permission_id' => 47,
    'role_id' => 10,
  ),
  45 => 
  array (
    'permission_id' => 48,
    'role_id' => 10,
  ),
  46 => 
  array (
    'permission_id' => 49,
    'role_id' => 10,
  ),
  47 => 
  array (
    'permission_id' => 50,
    'role_id' => 10,
  ),
  48 => 
  array (
    'permission_id' => 51,
    'role_id' => 10,
  ),
  49 => 
  array (
    'permission_id' => 52,
    'role_id' => 10,
  ),
  50 => 
  array (
    'permission_id' => 53,
    'role_id' => 10,
  ),
  51 => 
  array (
    'permission_id' => 54,
    'role_id' => 10,
  ),
  52 => 
  array (
    'permission_id' => 55,
    'role_id' => 10,
  ),
  53 => 
  array (
    'permission_id' => 61,
    'role_id' => 10,
  ),
  54 => 
  array (
    'permission_id' => 62,
    'role_id' => 10,
  ),
  55 => 
  array (
    'permission_id' => 65,
    'role_id' => 10,
  ),
  56 => 
  array (
    'permission_id' => 1,
    'role_id' => 11,
  ),
  57 => 
  array (
    'permission_id' => 2,
    'role_id' => 11,
  ),
  58 => 
  array (
    'permission_id' => 11,
    'role_id' => 11,
  ),
  59 => 
  array (
    'permission_id' => 12,
    'role_id' => 11,
  ),
  60 => 
  array (
    'permission_id' => 13,
    'role_id' => 11,
  ),
  61 => 
  array (
    'permission_id' => 14,
    'role_id' => 11,
  ),
  62 => 
  array (
    'permission_id' => 15,
    'role_id' => 11,
  ),
  63 => 
  array (
    'permission_id' => 16,
    'role_id' => 11,
  ),
  64 => 
  array (
    'permission_id' => 17,
    'role_id' => 11,
  ),
  65 => 
  array (
    'permission_id' => 18,
    'role_id' => 11,
  ),
  66 => 
  array (
    'permission_id' => 34,
    'role_id' => 11,
  ),
  67 => 
  array (
    'permission_id' => 35,
    'role_id' => 11,
  ),
  68 => 
  array (
    'permission_id' => 61,
    'role_id' => 11,
  ),
  69 => 
  array (
    'permission_id' => 62,
    'role_id' => 11,
  ),
  70 => 
  array (
    'permission_id' => 38,
    'role_id' => 12,
  ),
  71 => 
  array (
    'permission_id' => 39,
    'role_id' => 12,
  ),
  72 => 
  array (
    'permission_id' => 40,
    'role_id' => 12,
  ),
  73 => 
  array (
    'permission_id' => 41,
    'role_id' => 12,
  ),
  74 => 
  array (
    'permission_id' => 44,
    'role_id' => 12,
  ),
  75 => 
  array (
    'permission_id' => 45,
    'role_id' => 12,
  ),
  76 => 
  array (
    'permission_id' => 46,
    'role_id' => 12,
  ),
  77 => 
  array (
    'permission_id' => 47,
    'role_id' => 12,
  ),
  78 => 
  array (
    'permission_id' => 48,
    'role_id' => 12,
  ),
  79 => 
  array (
    'permission_id' => 49,
    'role_id' => 12,
  ),
  80 => 
  array (
    'permission_id' => 50,
    'role_id' => 12,
  ),
  81 => 
  array (
    'permission_id' => 51,
    'role_id' => 12,
  ),
  82 => 
  array (
    'permission_id' => 15,
    'role_id' => 13,
  ),
  83 => 
  array (
    'permission_id' => 16,
    'role_id' => 13,
  ),
  84 => 
  array (
    'permission_id' => 34,
    'role_id' => 13,
  ),
  85 => 
  array (
    'permission_id' => 35,
    'role_id' => 13,
  ),
), 200) as $chunk) {
            DB::table('permission_role')->insert($chunk);
        }
    }
}
