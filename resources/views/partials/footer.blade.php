<div id="section-footer" class="w-full
            h-full
            relative
            overflow-hidden
            block
            z-10
						
            bg-baznas-hero
            bg-top
            bg-auto

            before:content-['']
            before:absolute
            before:inset-0
            before:block
            before:bg-black
            before:opacity-90
            before:z-[-5]
			">
    <div class="container mx-auto">

        <div class="w-full flex flex-row flex-wrap lg:flex-nowrap gap-6 mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-10">

            <div class="w-full lg:w-1/3 flex flex-col gap-4">
                <div class="flex items-center gap-4">
                    <img src="{{ asset('assets/img/logo-garuda.png') }}" alt="icon-garuda" width="100%" height="100%" class="object-cover object-center h-20 w-20">
                    <div class="flex flex-col">
                        <h5 class="text-3xl lg:text-4xl text-white font-semibold tracking-wide">BAZNAS</h5>
                        <h5 class="text-sm lg:text-base text-white font-normal">Kab. Lampung Utara</h5>
                    </div>
                </div>
                <p class="text-xs lg:text-sm text-white font-normal max-w-full lg:max-w-60">Lembaga Pemerintah Non Struktural yang bertanggungjawab dalam pengelolaan zakat di wilayah Kabupaten Lampung Utara</p>
            </div>

            <div class="w-full lg:w-1/4 lg:mx-auto flex flex-col gap-4 pt-4">
                <h5 class="text-base lg:text-lg text-white font-semibold">Channel BAZNAS</h5>
                <div class="flex flex-wrap items-center gap-4">
                    <a href="https://baznas.go.id/" class="inline-block text-hitambaznas bg-kuningbaznas1 hover:bg-kuningbaznas2 focus:ring-4 focus:ring-kuningbaznas2 font-normal rounded-lg text-xs lg:text-sm px-6 py-2.5 shadow-lg transition-all duration-500">BAZNAS Indonesia</a>
                    <a href="https://pid.baznas.go.id/" class="inline-block text-hitambaznas bg-kuningbaznas1 hover:bg-kuningbaznas2 focus:ring-4 focus:ring-kuningbaznas2 font-normal rounded-lg text-xs lg:text-sm px-6 py-2.5 shadow-lg transition-all duration-500">PID BAZNAS</a>
                    <a href="http://pustaka.baznas.go.id/" class="inline-block text-hitambaznas bg-kuningbaznas1 hover:bg-kuningbaznas2 focus:ring-4 focus:ring-kuningbaznas2 font-normal rounded-lg text-xs lg:text-sm px-6 py-2.5 shadow-lg transition-all duration-500">Pustaka BAZNAS</a>
                    <a href="https://www.youtube.com/channel/UCmY29I5na-P9Q108PY5By4w" class="inline-block text-hitambaznas bg-kuningbaznas1 hover:bg-kuningbaznas2 focus:ring-4 focus:ring-kuningbaznas2 font-normal rounded-lg text-xs lg:text-sm px-6 py-2.5 shadow-lg transition-all duration-500">BAZNAS TV</a>
                </div>
            </div>

            <div class="w-full lg:w-1/3 flex flex-col gap-4 pt-4 ml-auto">
                <h5 class="text-base lg:text-lg text-white font-semibold">Hubungi Kami</h5>
                <div class="flex gap-4 text-white">
                    <i class="fas fa-map-marker-alt"></i>
                    <p class="text-white font-normal text-xs lg:text-sm">{{ $dataConfig->office_address ?? '' }}</p>
                </div>
                <div class="flex gap-4 text-white">
                    <i class="fas fa-envelope"></i>
                    <p class="text-white font-normal text-xs lg:text-sm">{{ $dataConfig->office_email ?? '' }}</p>
                </div>
                <div class="flex gap-4 text-white">
                    <i class="fas fa-phone"></i>
                    <p class="text-white font-normal text-xs lg:text-sm">{{ $dataConfig->office_phone ?? '' }}</p>
                </div>
                <div class="flex gap-4">
                    @foreach ($dataSocial as $item)
                    <a href="{{ $item->url }}" title="{{ $item->title }}" class="inline-block {{ strtolower($item->title) == 'facebook' ? 'text-blue-500' : ( strtolower($item->title) == 'instagram' ? 'text-pink-500' : ( strtolower($item->title) == 'whatsapp' ? 'text-green-500' : 'text-kuningbaznas1' ) ) }} font-normal text-lg lg:text-xl transition-all duration-500">
                        <i class="{{ $item->icon }}"></i>
                    </a>
                    @endforeach
                </div>

            </div>

        </div>

        <div class="w-full px-4 sm:px-6 lg:px-8">
            <div class="w-full block border-t-2 border-hijaubaznas">
            </div>
        </div>

        <div class="w-full flex flex-row justify-between gap-6 px-4 sm:px-6 lg:px-8 pt-4 pb-4">
            <p class="text-white font-normal text-xs lg:text-sm">Copyright @ {{ now()->format('Y') }} BAZNAS Kab. Lampung Utara</p>
            <p class="text-white font-normal text-xs lg:text-sm ml-auto text-right">Developed by <a href="https://www.instagram.com/haidar_shalahuddin/">Haidar Shalahuddin</a></p>
        </div>
    </div>
</div>