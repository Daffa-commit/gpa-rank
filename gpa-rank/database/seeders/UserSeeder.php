<?php

namespace Database\Seeders;

use App\Models\Prodi;
use App\Models\Semester;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@test.com'],
            [
                'name' => 'Admin GPA Rank',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
                'tampil_publik' => false,
            ]
        );

        $prodiIds = Prodi::pluck('id');
        $statusSemesterDua = [
            Semester::STATUS_APPROVED,
            Semester::STATUS_APPROVED,
            Semester::STATUS_PENDING,
            Semester::STATUS_DRAFT,
            Semester::STATUS_REJECTED,
        ];

        foreach (range(1, 5) as $i) {
            $user = User::firstOrCreate(
                ['email' => "mhs{$i}@test.com"],
                [
                    'name' => "Mahasiswa {$i}",
                    'password' => Hash::make('password'),
                    'role' => User::ROLE_MAHASISWA,
                    'prodi_id' => $prodiIds[($i - 1) % 3],
                    'angkatan' => 2021 + ($i % 3),
                ]
            );

            foreach ([1, 2] as $semesterKe) {
                $status = $semesterKe === 1
                    ? Semester::STATUS_APPROVED
                    : $statusSemesterDua[$i - 1];

                $semester = $user->semesters()->firstOrCreate(
                    ['semester_ke' => $semesterKe],
                    [
                        'status' => $status,
                        'catatan_verifikator' => $status === Semester::STATUS_REJECTED
                            ? 'KHS kurang jelas, silakan unggah ulang.'
                            : null,
                    ]
                );

                foreach ($this->courseGrades($semesterKe) as [$namaMk, $sks, $nilai]) {
                    $semester->courseGrades()->firstOrCreate(
                        ['nama_mk' => $namaMk],
                        ['sks' => $sks, 'nilai' => $nilai]
                    );
                }
            }
        }
    }

    /** @return array<int, array{0: string, 1: int, 2: string}> */
    private function courseGrades(int $semesterKe): array
    {
        $namaMk = ['Pemrograman', 'Struktur Data', 'Basis Data', 'Matematika Diskrit'];
        $sks = [3, 3, 2, 3];
        $nilai = $semesterKe === 1 ? ['B', 'AB', 'A', 'B'] : ['AB', 'A', 'A', 'AB'];

        return array_map(
            fn (string $mk, int $jumlahSks, string $grade) => [$mk, $jumlahSks, $grade],
            $namaMk,
            $sks,
            $nilai
        );
    }
}
