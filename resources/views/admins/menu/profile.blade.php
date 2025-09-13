@extends('layouts.dash')
@section('content')
<div class="flex-1 p-6 overflow-y-auto">
    <!-- Profile Panel -->
    <div class="overflow-hidden">
        <!-- Header -->
        <div class="flex items-start flex-col p-6 text-gray-900 shadow-md backdrop-blur-md">
            <div class="flex items-center justify-center gap-3">
                <h2 class="text-xl sm:text-2xl font-bold tracking-wide">
                    Profile Settings
                </h2>
            </div>
            <p class="text-sm text-gray-600">Manage your accounts information and preferences</p>
        </div>
    </div>
    <div class="p-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Kolom Kiri: Profile Photo -->
        <div class="bg-gradient-to-b from-white to-gray-50 rounded-2xl shadow-md p-6">
            <!-- Header -->
            <div class="flex items-center gap-3 mb-4">
                <div class="bg-gray-100 text-gray-600 p-2 rounded-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" 
                        class="w-6 h-6" viewBox="0 0 640 640" fill="currentColor">
                        <path d="M257.1 96C238.4 96 220.9 105.4 210.5 120.9L184.5 160L128 160C92.7 160 64 188.7 
                                64 224L64 480C64 515.3 92.7 544 128 544L512 544C547.3 544 576 515.3 
                                576 480L576 224C576 188.7 547.3 160 512 160L455.5 160L429.5 120.9C419.1 
                                105.4 401.6 96 382.9 96L257.1 96zM250.4 147.6C251.9 145.4 254.4 144 
                                257.1 144L382.8 144C385.5 144 388 145.3 389.5 147.6L422.7 197.4C427.2 
                                204.1 434.6 208.1 442.7 208.1L512 208.1C520.8 208.1 528 215.3 
                                528 224.1L528 480.1C528 488.9 520.8 496.1 512 496.1L128 496C119.2 
                                496 112 488.8 112 480L112 224C112 215.2 119.2 208 128 208L197.3 
                                208C205.3 208 212.8 204 217.3 197.3L250.5 147.5zM320 448C381.9 448 
                                432 397.9 432 336C432 274.1 381.9 224 320 224C258.1 224 208 274.1 
                                208 336C208 397.9 258.1 448 320 448zM256 336C256 300.7 284.7 272 
                                320 272C355.3 272 384 300.7 384 336C384 371.3 355.3 400 320 400C284.7 
                                400 256 371.3 256 336z"/>
                    </svg>
                </div>
                <h2 class="font-bold text-xl text-gray-900">Profile Photo</h2>
            </div>

            <!-- Foto -->
            <div class="flex flex-col items-center">
                <img class="w-28 h-28 rounded-full border-4 border-gray-200 shadow-md" 
                    src="{{ Auth::user()->profile ? asset('storage/'.Auth::user()->profile) : asset('frontend/logoh-removebg.png') }}" 
                    alt="Profile Photo">

                <!-- Nama & Email -->
                <h3 class="font-semibold text-lg text-gray-900 mt-3">
                    {{ Auth::user()->name }}
                </h3>
                <p class="text-sm text-gray-600">{{ Auth::user()->email }}</p>

                <!-- Tombol Edit -->
                <form action="{{ route('photoUpdate') }}" method="POST" enctype="multipart/form-data" class="mt-4">
                    @csrf
                    @method('PUT')
                    <input 
                        type="file" 
                        name="profile" 
                        accept="image/*" 
                        class="hidden" 
                        id="photoInput"
                        onchange="this.form.submit()"
                    >
                    <label for="photoInput" 
                        class="cursor-pointer px-4 py-2 flex items-center gap-2 rounded-lg border text-gray-900 text-sm font-semibold hover:bg-gray-100 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" 
                            class="w-6 h-6" viewBox="0 0 640 640" fill="currentColor">
                            <path d="M257.1 96C238.4 96 220.9 105.4 210.5 120.9L184.5 160L128 160C92.7 160 64 188.7 
                                    64 224L64 480C64 515.3 92.7 544 128 544L512 544C547.3 544 576 515.3 
                                    576 480L576 224C576 188.7 547.3 160 512 160L455.5 160L429.5 120.9C419.1 
                                    105.4 401.6 96 382.9 96L257.1 96zM250.4 147.6C251.9 145.4 254.4 144 
                                    257.1 144L382.8 144C385.5 144 388 145.3 389.5 147.6L422.7 197.4C427.2 
                                    204.1 434.6 208.1 442.7 208.1L512 208.1C520.8 208.1 528 215.3 
                                    528 224.1L528 480.1C528 488.9 520.8 496.1 512 496.1L128 496C119.2 
                                    496 112 488.8 112 480L112 224C112 215.2 119.2 208 128 208L197.3 
                                    208C205.3 208 212.8 204 217.3 197.3L250.5 147.5zM320 448C381.9 448 
                                    432 397.9 432 336C432 274.1 381.9 224 320 224C258.1 224 208 274.1 
                                    208 336C208 397.9 258.1 448 320 448zM256 336C256 300.7 284.7 272 
                                    320 272C355.3 272 384 300.7 384 336C384 371.3 355.3 400 320 400C284.7 
                                    400 256 371.3 256 336z"/>
                        </svg>
                        Change Photo
                    </label>
                </form>
            </div>

            <!-- Photo Tips -->
            <div class="bg-blue-50 border border-blue-300 rounded-xl p-5 mt-5">
                <h4 class="text-blue-700 font-semibold flex items-center gap-2 mb-3">
                    ⚡ Photo Tips
                </h4>
                <ul class="list-disc list-inside space-y-2 text-gray-700 text-sm">
                    <li>Use a clear and sharp photo</li>
                    <li>Square photos work best</li>
                    <li>Maximum file size: 2MB</li>
                    <li>Supported: JPG, PNG, GIF</li>
                </ul>
            </div>
        </div>

        <!-- Kolom Kanan: Personal Info -->
        <div class="lg:col-span-2">
            <div class="bg-gradient-to-b from-white to-gray-50 rounded-2xl shadow-md p-6">
                <div class="flex items-center gap-3 mb-6">
                    <div class="bg-gray-100 text-gray-600 p-2 rounded-xl">
                        <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" fill="currentColor">
                            <path d="M240 192C240 147.8 275.8 112 320 112C364.2 112 400 147.8 400 192C400 236.2 
                                    364.2 272 320 272C275.8 272 240 236.2 240 192zM448 192C448 121.3 
                                    390.7 64 320 64C249.3 64 192 121.3 192 192C192 262.7 249.3 320 
                                    320 320C390.7 320 448 262.7 448 192zM144 544C144 473.3 201.3 
                                    416 272 416L368 416C438.7 416 496 473.3 496 544L496 552C496 
                                    565.3 506.7 576 520 576C533.3 576 544 565.3 544 552L544 
                                    544C544 446.8 465.2 368 368 368L272 368C174.8 368 96 
                                    446.8 96 544L96 552C96 565.3 106.7 576 120 576C133.3 
                                    576 144 565.3 144 552L144 544z"/>
                        </svg>
                    </div>
                    <h2 class="font-bold text-xl text-gray-900">Personal Information</h2>
                </div>

                <!-- Isi personal info -->
                <form class="text-gray-600 space-y-4" action="{{ route('profileSave') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                        <!-- Full Name -->
                        <div class="flex flex-col gap-1">
                            <div class="flex items-center gap-2">
                                <i class="fa-regular fa-user"></i>
                                <label class="font-semibold text-gray-900" for="name">Full Name</label>
                            </div>
                            <input 
                                id="name" 
                                type="text" 
                                name="name" 
                                placeholder="Masukkan username"
                                value="{{ Auth::user()->name }}" 
                                class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring focus:ring-blue-100"
                            >
                        </div>

                        <!-- Email -->
                        <div class="flex flex-col gap-1">
                            <div class="flex items-center gap-2">
                                <i class="fa-regular fa-envelope"></i>
                                <label class="font-semibold text-gray-900" for="email">Email Address</label>
                            </div>
                            <input 
                                id="email" 
                                type="email" 
                                name="email" 
                                placeholder="Masukkan email"
                                value="{{ Auth::user()->email }}" 
                                class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring focus:ring-blue-100"
                            >
                        </div>

                        <!-- Phone -->
                        <div class="flex flex-col gap-1 lg:col-span-2">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-phone"></i>
                                <label class="font-semibold text-gray-900" for="phone">Phone Number</label>
                            </div>
                            <input 
                                id="phone" 
                                type="text" 
                                name="phone" 
                                placeholder="Masukkan nomor ponsel"
                                value="{{ Auth::user()->phone }}" 
                                class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring focus:ring-blue-100"
                            >
                        </div>

                        <!-- Address -->
                        <div class="flex flex-col gap-1 lg:col-span-2">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-location-dot"></i>
                                <label class="font-semibold text-gray-900" for="alamat">Address</label>
                            </div>
                            <input 
                                id="address" 
                                type="text" 
                                name="alamat" 
                                placeholder="Masukkan alamat"
                                value="{{ Auth::user()->alamat }}" 
                                class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring focus:ring-blue-100"
                            >
                        </div>

                        <!-- Bio -->
                        <div class="flex flex-col gap-1 lg:col-span-2">
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-blog"></i>
                                <label class="font-semibold text-gray-900" for="bio">Bio</label>
                            </div>
                            <input 
                                id="bio" 
                                type="text" 
                                name="bio" 
                                placeholder="Masukkan bio"
                                value="{{ Auth::user()->bio }}" 
                                class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring focus:ring-blue-100"
                            >
                        </div>
                    </div>
                    <div class="bg-gradient-to-b from-white to-gray-50 rounded-2xl shadow-md p-6 mt-4">
                        <h2 class="font-bold text-xl text-gray-900">Account Actions</h2>
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-3 mt-4">
                            <button type="submit" class="bg-gray-400 hover:bg-gray-600 text-white px-5 py-2 rounded-lg shadow-md transition">💾 Save Appearance Settings</button>
                            <button type="submit" name="reset_default" class="text-gray-900 hover:bg-gray-100 px-5 py-2 rounded-lg shadow-md transition">Reset to Default</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection