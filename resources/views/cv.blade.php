
@extends('layouts.app')

@section('title', 'CV - ' . $nama)

@section('content')

    <div class="p-4 md:p-8">
        
        <div class="container mx-auto max-w-5xl bg-white shadow-xl rounded-lg overflow-hidden">
            
            <div class="grid md:grid-cols-[300px_1fr]">
                
                <aside class="sidebar bg-cv-orange-light p-8 relative">
                    
                    <div class="absolute top-0 left-0 w-full h-2.5 bg-cv-orange-dark"></div>

                    <h1 class="profile-name text-4xl font-bold text-gray-800 leading-tight">{{ $nama }}</h1>
                    
                    <img src="{{ $foto_profil }}" alt="Foto Profil" class="w-40 h-40 rounded-full object-cover border-4 border-white shadow-md my-6">
                    
                    <section class="sidebar-section mt-8">
                        <h2 class="sidebar-title text-xl font-bold text-gray-900 border-b-2 border-cv-orange-dark pb-2 mb-4">Kontak</h2>
                        <div class="space-y-3">
                            @foreach($kontak as $item)
                                <div class="contact-item flex items-center text-sm text-gray-700">
                                    <span class="icon w-8 h-8 bg-cv-blue text-white rounded-full flex items-center justify-center mr-3 text-xs flex-shrink-0">
                                        <i class="{{ $item['icon'] }}"></i>
                                    </span>
                                    <span>{{ $item['teks'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <section class="sidebar-section mt-8">
                        <h2 class="sidebar-title text-xl font-bold text-gray-900 border-b-2 border-cv-orange-dark pb-2 mb-4">Tentang Saya</h2>
                        <p class="text-sm text-gray-700 leading-relaxed">{{ $tentang_saya }}</p>
                    </section>

                    <section class="sidebar-section mt-8">
                        <h2 class="sidebar-title text-xl font-bold text-gray-900 border-b-2 border-cv-orange-dark pb-2 mb-4">Soft Skill</h2>
                        <ul class="list-none p-0 space-y-2">
                            @foreach($soft_skills as $skill)
                                <li class="relative pl-6 text-sm text-gray-700">
                                    <span class="absolute left-0 top-0.5 text-cv-blue font-bold text-xl leading-none">•</span>
                                    {{ $skill }}
                                </li>
                            @endforeach
                        </ul>
                    </section>
                </aside>

                <main class="main-content p-8 md:p-10">

                    <section>
                        <h2 class="main-title text-3xl font-bold text-cv-blue border-b-4 border-cv-blue pb-2 mb-8">Pendidikan</h2>
                        <div class="relative"> @foreach($pendidikan as $p)
                               
                                <div class="group last:pb-0">
                                    <x-timeline-item
                                        :title="$p['gelar']"
                                        :subtitle="$p['sekolah']"
                                        :date="$p['tahun']"
                                    />
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <section class="mt-10">
                        <h2 class="main-title text-3xl font-bold text-cv-blue border-b-4 border-cv-blue pb-2 mb-8">Pengalaman</h2>
                        <div class="relative">
                            @foreach($pengalaman as $p)
                                <div class="group last:pb-0">
                                    <x-timeline-item
                                        :title="$p['posisi']"
                                        :subtitle="$p['perusahaan']"
                                        :date="$p['tahun']"
                                    >
                                        {{ $p['deskripsi'] }}
                                    </x-timeline-item>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <section class="mt-10">
                        <h2 class="main-title text-3xl font-bold text-cv-blue border-b-4 border-cv-blue pb-2 mb-8">Hard Skill</h2>
                        <ul class="list-none p-0 space-y-2">
                             @foreach($hard_skills as $skill)
                                <li class="relative pl-6 text-sm text-gray-700">
                                    <span class="absolute left-0 top-0.5 text-cv-blue font-bold text-xl leading-none">•</span>
                                    {{ $skill }}
                                </li>
                            @endforeach
                        </ul>
                    </section>

                </main>
            </div>
        </div>
    </div>
@endsection