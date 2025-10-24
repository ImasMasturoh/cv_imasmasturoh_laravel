<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CvController extends Controller
{
    public function show()
    {
        $data = [
            'nama' => 'Imas Masturoh',
            'foto_profil' => asset('images/Imas Masturoh.JPG'),
            'kontak' => [
                ['icon' => 'fas fa-phone-alt', 'teks' => '085523607834'],
                ['icon' => 'fas fa-envelope', 'teks' => 'imastmasturoh2310@gmail.com'],
                ['icon' => 'fas fa-map-marker-alt', 'teks' => 'Yogyakarta, Indonesia'],
            ],
            'tentang_saya' => 'Saya adalah mahasiswa aktif jurusan Sistem Informasi dengan minat besar pada desain dan eksplorasi kreativitas. Saya terbiasa mengembangkan karya yang tidak hanya berfungsi dengan baik,
             tetapi juga memiliki nilai estetika yang kuat',

            'soft_skills' => [
                'Kreatif', 'Kerja Sama Tim', 'Berkomitmen Tinggi', 
                'Manajemen Waktu', 'Keterampilan Komunikasi'
            ],

            'hard_skills' => [
                'Figma', 'Canva', 'Adobe Illustrator', 'Microsoft Office'
            ],

            'pendidikan' => [
                [
                    'gelar' => 'Administrasi Perkantoran',
                    'sekolah' => 'SMKN 2 KUNINGAN',
                    'tahun' => '2019 - 2022',
                    'deskripsi' => null
                ],
                [
                    'gelar' => 'Sistem Informasi',
                    'sekolah' => 'UNIVERSITAS TEKNOLOGI YOGYAKARTA',
                    'tahun' => '2023 - sekarang',
                    'deskripsi' => null
                ]
            ],

            'pengalaman' => [
                [
                    'posisi' => 'Staff Sie Design',
                    'perusahaan' => 'Pameran Fotografi x Seni Rupa " Gelar Karya "',
                    'tahun' => 'Feb 2024',
                    'deskripsi' => 'Mengembangkan konsep visual yang selaras dengan tema dan tujuan acara. Mendesain poster, spanduk, banner, sticker, InstaStory.'
                ],
                [
                    'posisi' => 'Sekretaris',
                    'perusahaan' => 'Himpunan Mahasiswa Sistem Informasi',
                    'tahun' => 'Sep 2024 - Sekarang',
                    'deskripsi' => 'Mengelola korespondensi, termasuk notulen rapat dan arsip. Menyusun dokumen-dokumen penting. Membuat proposal proker dan Laporan Pertanggungjawaban.'
                ],
                [
                    'posisi' => 'Staff Graphic Design',
                    'perusahaan' => 'UTY Growpath Expo Season 2',
                    'tahun' => 'Agu 2024 - Des 2024',
                    'deskripsi' => 'Mengembangkan konsep visual yang selaras dengan tema dan tujuan acara. Mendesain episode story, poster, banner, Photoboth, InstaStory Template, Sticker, dan desain Proposal Sponsor'
                ],
              
                [
                    'posisi' => 'Chief Creative Officer',
                    'perusahaan' => 'P2MW Hubung\'ins',
                    'tahun' => 'Feb 2025 - Sekarang',
                    'deskripsi' => 'Memimpin dan mengarahkan visi kreatif, mengawasi tim desain, memastikan konsistensi brand, serta menghadirkan ide inovatif yang mendukung tujuan organisasi.'
                ]
            ]
        ];

        return view('cv', $data);
    }
}