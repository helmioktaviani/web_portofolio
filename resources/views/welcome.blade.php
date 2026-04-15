<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 scroll-smooth font-sans">

<!-- Navbar -->
<nav class="bg-white/80 backdrop-blur shadow-md p-4 flex justify-between sticky top-0 z-50">
    <h1 class="text-xl font-bold text-red-500">Portofolio</h1>
    <div class="space-x-4 text-sm md:text-base">
        <a href="#about" class="hover:text-red-500">About</a>
        <a href="#skill" class="hover:text-red-500">Skill</a>
        <a href="#experience" class="hover:text-red-500">Experience</a>
        <a href="#project" class="hover:text-red-500">Project</a>
        <a href="#contact" class="hover:text-red-500">Contact</a>
    </div>
</nav>

<!-- HERO -->
<section class="text-center py-24 bg-gradient-to-r from-red-500 via-pink-500 to-purple-500 text-white">

    <!-- FOTO PROFILE -->
    <div class="w-28 h-28 mx-auto mb-6 rounded-full overflow-hidden 
            bg-gradient-to-r from-blue-500 to-indigo-500 
            flex items-center justify-center shadow-xl">

    <img src="{{ asset('image/poto gue.jpeg') }}"
     class="w-full h-full object-cover rounded-full">
</div>
    <!-- TEXT -->
    <h2 class="text-5xl font-extrabold mb-4">Halo, Saya Helmi 👋</h2>
    <p class="text-lg opacity-90">Web Developer Laravel</p>

    <!-- BUTTON -->
    <div class="mt-6">
        <a href="#project" 
           class="bg-white text-red-500 px-6 py-2 rounded-full font-semibold shadow hover:scale-105 transition">
            Lihat Project
        </a>
    </div>

</section>

<!-- ABOUT -->
<section id="skill" class="p-12 bg-gray-100">
    <h2 class="text-2xl font-bold mb-6 border-b pb-2 max-auto text-center">About Me</h2>

    <div class="text-gray-600 leading-relaxed text-left space-y-2">
        <p><strong>Vission:</strong>Saya murid SMKN 4 TASIKLMALAYA, saya kelas 11 PPLG 3 selama 2 tahun saya bersekolah di SMKN 4 memiliki kemampuan berkomunikasi dengan baik, berkembang di keahlian web</p>
        <p><strong>Mission:</strong> Setelah lulus di SMKN 4 TASIKMALAYA saya mendapatkan pekerjaan yang bagus</p>
        <p><strong>Location:</strong>kp. saripin kec. purbaratu</p>
        <p class="mb-0"><strong>Date of Birth:</strong> Oct 2, 2009</p>
    </div>
</section>
<!-- SKILL -->
<section id="skill" class="p-12 bg-gray-100">
    <h2 class="text-2xl font-bold mb-6 border-b pb-2 max-auto text-center">My Skills</h2>

    <div class="grid md:grid-cols-4 gap-6">
        @forelse($skills as $skill)
            <div class="bg-white p-6 rounded-xl shadow hover:shadow-2xl transition text-left">
                <p class="font-bold">{{ $skill->name }}</p>
                <p><span class="font-bold">Laravel</p>
                <p><span class="font-bold">Intermediate</p>
            </div>
        @empty
            <p class="col-span-4">Tidak ada skill</p>
        @endforelse
    </div>
</section>

<!-- EXPERIENCE -->
<section id="experience" class="p-12 bg-white">
    <h2 class="text-2xl font-bold mb-6 border-b pb-2 max-auto text-center">Experience</h2>

<div class="space-y-6">
    @forelse($experiences as $exp)
        <div class="bg-gray-50 p-6 rounded-xl shadow hover:shadow-lg transition border-l-4 border-red-500 text-left">
            <p class="text-xs text-red-500 font-semibold">Student intern</p>
            <p class="text-xs text-red-500 font-semibold">2026-04-11 00:00:00-2026-02-10 00:00:00</p>

            <h3 class="font-bold text-lg">{{ $exp->title }}</h3>
            <p class="text-sm text-gray-500 mb-2">{{ $exp->year }}</p>
            <p class="text-gray-600">{{ $exp->description }}</p>
        </div>
    @empty
        <p>Tidak ada pengalaman</p>
    @endforelse
</div>
</section>

<!-- PROJECTS -->
<section id="projects" class="bg-white py-10">
    <div class="max-w-6xl mx-auto px-6">
        <h2 class="text-2xl font-bold mb-6 border-b pb-2 max-auto text-center">Projects</h2>

        <div class="grid md:grid-cols-3 gap-6">
            @foreach($projects as $project)
                <div class="bg-gray-50 rounded-xl shadow hover:shadow-lg transition overflow-hidden">

                    @if($project->thumbnail)
                        <img src="{{ asset('storage/' . $project->thumbnail) }}"
                             class="w-full h-40 object-cover">
                    @endif

                    <div class="p-4">
                        <h3 class="font-semibold text-lg">{{ $project->project_title }}</h3>
                        <p class="text-sm text-gray-500">{{ $project->project_type }}</p>

                        <p class="text-sm mt-2 text-gray-600 line-clamp-3">
                            {{ $project->description }}
                        </p>

                        <div class="mt-3 flex gap-3">
                            @if($project->project_url)
                                <a href="{{ $project->project_url }}" class="text-pink-500 text-sm">Live</a>
                            @endif

                            @if($project->github_url)
                                <a href="{{ $project->github_url }}" class="text-pink-500 text-sm">GitHub</a>
                            @endif
                        </div>
                    </div>

                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CONTACT -->
<section id="contact" class="p-12 bg-gray-200">
    <h2 class="text-2xl font-bold mb-6 border-b pb-2 max-auto text-center">Contact</h2>

    <div class="grid md:grid-cols-2 gap-6">
        @forelse($contacts as $contact)
            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition text-left">
                <p class="font-semibold text-red-500">{{ $contact->contact_type }}</p>
                <p class="text-gray-600">{{ $contact->contact_value }}</p>
            </div>
        @empty
            <p class="col-span-2">Tidak ada kontak</p>
        @endforelse
    </div>
</section>

<!-- FOOTER -->
<footer class="text-center p-6 bg-black text-white">
    © {{ date('Y') }} Helmi
</footer>

</body>
</html>