<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\School;
use App\Models\Student;
use App\Models\Classroom;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
        ]);

        // Create school data
        $school = School::create([
            'nama' => 'SDN 1 Jakarta',
            'alamat' => 'Jl. Pendidikan No. 123, Jakarta Pusat',
            'nis' => '101234567890',
        ]);

        // Create classrooms for grades 1-6
        $classrooms = [];
        for ($i = 1; $i <= 6; $i++) {
            $classrooms[$i] = Classroom::create([
                'nama_kelas' => "Kelas {$i}A",
                'jenjang_kelas' => $i,
            ]);
        }

        // Create sample students
        $students = [
            [
                'nama' => 'Ahmad Rizki',
                'pob' => 'Jakarta',
                'dob' => '2014-05-15',
                'alamat' => 'Jl. Mawar No. 10, Jakarta',
                'nama_ayah' => 'Budi Santoso',
                'nama_ibu' => 'Siti Nurhaliza',
                'classroom' => 1,
            ],
            [
                'nama' => 'Siti Aisyah',
                'pob' => 'Bandung',
                'dob' => '2014-03-20',
                'alamat' => 'Jl. Melati No. 5, Jakarta',
                'nama_ayah' => 'Joko Widodo',
                'nama_ibu' => 'Ani Yudhoyono',
                'classroom' => 1,
            ],
            [
                'nama' => 'Budi Cahyono',
                'pob' => 'Surabaya',
                'dob' => '2013-08-10',
                'alamat' => 'Jl. Anggrek No. 15, Jakarta',
                'nama_ayah' => 'Susilo Bambang',
                'nama_ibu' => 'Kristiani Herrawati',
                'classroom' => 2,
            ],
            [
                'nama' => 'Dewi Lestari',
                'pob' => 'Yogyakarta',
                'dob' => '2013-11-25',
                'alamat' => 'Jl. Kenanga No. 20, Jakarta',
                'nama_ayah' => 'Bambang Pamungkas',
                'nama_ibu' => 'Rini Soemarno',
                'classroom' => 2,
            ],
            [
                'nama' => 'Eko Prasetyo',
                'pob' => 'Semarang',
                'dob' => '2012-02-14',
                'alamat' => 'Jl. Dahlia No. 8, Jakarta',
                'nama_ayah' => 'Agus Martowardojo',
                'nama_ibu' => 'Sri Mulyani',
                'classroom' => 3,
            ],
            [
                'nama' => 'Fitri Handayani',
                'pob' => 'Medan',
                'dob' => '2012-07-30',
                'alamat' => 'Jl. Tulip No. 12, Jakarta',
                'nama_ayah' => 'Wiranto Kusuma',
                'nama_ibu' => 'Retno Marsudi',
                'classroom' => 3,
            ],
            [
                'nama' => 'Gilang Ramadhan',
                'pob' => 'Jakarta',
                'dob' => '2011-09-05',
                'alamat' => 'Jl. Sakura No. 25, Jakarta',
                'nama_ayah' => 'Prabowo Subianto',
                'nama_ibu' => 'Titiek Soeharto',
                'classroom' => 4,
            ],
            [
                'nama' => 'Hana Pertiwi',
                'pob' => 'Makassar',
                'dob' => '2011-12-18',
                'alamat' => 'Jl. Kamboja No. 30, Jakarta',
                'nama_ayah' => 'Sandiaga Uno',
                'nama_ibu' => 'Nur Asia',
                'classroom' => 4,
            ],
            [
                'nama' => 'Irfan Hakim',
                'pob' => 'Palembang',
                'dob' => '2010-04-22',
                'alamat' => 'Jl. Mawar Putih No. 7, Jakarta',
                'nama_ayah' => 'Ridwan Kamil',
                'nama_ibu' => 'Atalia Praratya',
                'classroom' => 5,
            ],
            [
                'nama' => 'Julia Perez',
                'pob' => 'Surabaya',
                'dob' => '2010-06-11',
                'alamat' => 'Jl. Bougenville No. 18, Jakarta',
                'nama_ayah' => 'Anies Baswedan',
                'nama_ibu' => 'Fery Farhati',
                'classroom' => 5,
            ],
            [
                'nama' => 'Kemal Pasha',
                'pob' => 'Jakarta',
                'dob' => '2009-01-08',
                'alamat' => 'Jl. Flamboyan No. 22, Jakarta',
                'nama_ayah' => 'Ganjar Pranowo',
                'nama_ibu' => 'Siti Atikoh',
                'classroom' => 6,
            ],
            [
                'nama' => 'Linda Sari',
                'pob' => 'Bandung',
                'dob' => '2009-10-16',
                'alamat' => 'Jl. Cempaka No. 14, Jakarta',
                'nama_ayah' => 'Mahfud MD',
                'nama_ibu' => 'Mutmainah',
                'classroom' => 6,
            ],
        ];

        foreach ($students as $studentData) {
            $classroomId = $studentData['classroom'];
            unset($studentData['classroom']);
            
            $student = Student::create($studentData);
            $student->classrooms()->attach($classrooms[$classroomId]->id);
        }
    }
}
