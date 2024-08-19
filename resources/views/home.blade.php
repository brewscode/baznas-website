@extends('layouts.layout_landing')

@push('styles')
<style>
  .lightbox {
    position: fixed;
    inset: 0;
    height: 100vh;
    width: 100vw;
    background-color: rgba(0, 0, 0, 0.8);
    z-index: 999;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .lightbox-container {
    height: calc(100vh - 100px);
    width: calc(100vw - 100px);
    display: flex;
    justify-content: center;
    align-items: center;
  }
</style>
@endpush

@section('content')
<div id="section-hero" class="w-full
            h-full
            min-h-screen
            pb-24
            relative
            overflow-hidden
            block
            z-10
						
            bg-baznas-hero
            bg-cover
            bg-no-repeat
            bg-center

            before:content-['']
            before:absolute
            before:inset-0
            before:block
            before:bg-gradient-to-r
            before:from-hijaubaznas
            before:from-35%
            before:to-hijaubaznas/50
            before:z-[-5]
			">
  <div class="container mx-auto">

    @include('partials.navbar_landing')

    <!-- Top Navbar -->

    <div class="px-4 sm:px-6 lg:px-8">
      <h1 class="text-4xl md:text-5xl lg:text-6xl text-white font-semibold mt-32 md:mt-36 lg:mt-40 w-full lg:w-[50%] xl:w-[40%]">
        {{ $dataConfig->hero_title ?? '' }}
      </h1>

      <p class="w-full lg:w-1/2 text-xl lg:text-2xl text-white font-normal mt-8">
        {{ $dataConfig->hero_description ?? '' }}
      </p>

      <a href="#" class="inline-block text-hitambaznas bg-kuningbaznas1 hover:bg-kuningbaznas2 focus:ring-4 focus:ring-kuningbaznas2 font-medium rounded-lg text-base lg:text-lg px-8 py-2.5 mt-6 md:mt-8 lg:mt-10 shadow-lg transition-all duration-150">{{ $dataConfig->hero_cta_button_label ?? '' }}</a>
    </div>
  </div>

</div>
<!-- Section Hero -->

<div x-cloak x-data="{ visible: false }" x-intersect="visible = true" id="section-layanan" class="w-full
            h-full
            relative
            overflow-hidden
            block
            z-10
						
            bg-baznas-pattern-islamic
            bg-center
            bg-auto

            before:content-['']
            before:absolute
            before:inset-0
            before:block
            before:bg-creambaznas
            before:opacity-50
            before:z-[-5]
			">
  <div class="container mx-auto">

    <div class="w-full h-full mx-auto px-4 sm:px-6 lg:px-8 py-20 pb-24 lg:py-28 lg:pb-32 duration-1000 transition-all transform" :class="visible ? 'opacity-100' : 'opacity-0'">
      <div class="w-3/4 lg:w-1/2 mx-auto">
        <h3 class="w-full mx-auto flex items-center text-center overflow-hidden before:h-[4px] after:h-[4px] after:bg-hijaubaznas 
             after:inline-block after:relative after:align-middle after:w-full
             before:bg-hijaubaznas before:inline-block before:relative before:align-middle 
             before:w-full before:right-8 after:left-8 text-2xl lg:text-3xl text-hitambaznas font-semibold whitespace-nowrap p-4">
          Layanan
        </h3>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 px-20 mt-14">
        <div class="w-auto mx-auto hover:scale-125 transition duration-500">
          <div class="w-32 h-32 mx-auto flex items-center justify-center rounded-full bg-kuningbaznas1 shadow-lg">
            <img src="{{ asset('assets/img/icon-calculator.svg') }}" alt="icon-calculator" width="100%" height="100%" class="h-16 w-auto">
          </div>
          <p class="mx-auto whitespace-pre-line text-xl lg:text-2xl text-hitambaznas text-center font-semibold mt-4">Kalkulator
            Zakat
          </p>
        </div>
        <!-- Item Kalkultor -->
        <div class="w-auto mx-auto hover:scale-125 transition duration-500">
          <div class="w-32 h-32 mx-auto flex items-center justify-center rounded-full bg-kuningbaznas1 shadow-lg">
            <img src="{{ asset('assets/img/icon-payment.svg') }}" alt="icon-payment" width="100%" height="100%" class="h-16 w-auto">
          </div>
          <p class="mx-auto whitespace-pre-line text-xl lg:text-2xl text-hitambaznas text-center font-semibold mt-4">Bayar
            Zakat
          </p>
        </div>
        <!-- Item Bayar Zakat -->
        <div class="w-auto mx-auto hover:scale-125 transition duration-500">
          <div class="w-32 h-32 mx-auto flex items-center justify-center rounded-full bg-kuningbaznas1 shadow-lg">
            <img src="{{ asset('assets/img/icon-call.svg') }}" alt="icon-consultation" width="100%" height="100%" class="h-16 w-auto">
          </div>
          <p class="mx-auto whitespace-pre-line text-xl lg:text-2xl text-hitambaznas text-center font-semibold mt-4">Konsultasi
            Zakat
          </p>
        </div>
        <!-- Item Konsultasi -->
      </div>

    </div>
  </div>
</div>
<!-- Section Layanan -->

<div x-cloak x-data="{ visible: false }" x-intersect="visible = true" id="section-program" class="w-full
            h-full
            relative
            overflow-hidden
            block
            z-10
						
            bg-white
			">
  <div class="container mx-auto">

    <div class="w-full h-full mx-auto px-4 sm:px-6 lg:px-8 py-20 pb-24 lg:py-28 lg:pb-32 duration-1000 transition" :class="visible ? 'opacity-100 ' : 'opacity-0'">
      <div class="w-3/4 lg:w-1/2 mx-auto">
        <h3 class="w-full mx-auto flex items-center text-center overflow-hidden before:h-[4px] after:h-[4px] after:bg-hijaubaznas 
             after:inline-block after:relative after:align-middle after:w-full
             before:bg-hijaubaznas before:inline-block before:relative before:align-middle 
             before:w-full before:right-8 after:left-8 text-2xl lg:text-3xl text-hitambaznas font-semibold whitespace-nowrap p-4">
          Program Unggulan
        </h3>
      </div>

      <div class="w-full flex flex-row justify-center flex-wrap mt-14">
        <div class="flex w-full lg:w-1/2 p-4 lg:p-8">
          <div class="flex flex-col lg:flex-row items-center gap-8 bg-white hover:bg-bgtuacerdas border border-hijaubaznas px-8 py-6 rounded-xl shadow-xl transition-all duration-500">
            <div class="flex flex-none items-center justify-center w-28 h-28 rounded-full bg-bgcerdas">
              <img src="{{ asset('assets/img/icon-smart.svg') }}" alt="icon-calculator" width="auto" height="60px" class="h-16 w-16">
            </div>
            <div class="flex flex-col self-start">
              <p class="text-lg lg:text-xl text-hitambaznas font-bold">Lampung Utara Cerdas</p>
              <span class="text-sm lg:text-base text-hitambaznas font-normal mt-2">Bantuan perlengkapan sekolah dan beasiswa bagi peserta didik beprestasi dari keluarga fakir-miskin tingkat TK/SD/SMP/SMA/SMK.</span>
            </div>
          </div>
        </div>
        <!-- Item Cerdas -->
        <div class="flex w-full lg:w-1/2 p-4 lg:p-8">
          <div class="flex flex-col lg:flex-row items-center gap-8 bg-white hover:bg-bgtuataqwa border border-bordertaqwa px-8 py-6 rounded-xl shadow-xl transition-all duration-500">
            <div class="flex flex-none items-center justify-center w-28 h-28 rounded-full bg-bgtaqwa">
              <img src="{{ asset('assets/img/icon-pray.svg') }}" alt="icon-calculator" width="auto" height="60px" class="h-16 w-16">
            </div>
            <div class="flex flex-col self-start">
              <p class="text-lg lg:text-xl text-hitambaznas font-bold">Lampung Utara Taqwa</p>
              <span class="text-sm lg:text-base text-hitambaznas font-normal mt-2">Pelatihan untuk takmir Mmasjid, bantuan operasional TPA, bantuan untuk sabilillah, dan pengembangan SDM dan syiar Islam.</span>
            </div>
          </div>
        </div>
        <!-- Item Taqwa -->
        <div class="flex w-full lg:w-1/2 p-4 lg:p-8">
          <div class="flex flex-col lg:flex-row items-center gap-8 bg-white hover:bg-bgtuamakmur border border-bordermakmur px-8 py-6 rounded-xl shadow-xl transition-all duration-500">
            <div class="flex flex-none items-center justify-center w-28 h-28 rounded-full bg-bgmakmur">
              <img src="{{ asset('assets/img/icon-give.svg') }}" alt="icon-calculator" width="auto" height="60px" class="h-16 w-16">
            </div>
            <div class="flex flex-col self-start">
              <p class="text-lg lg:text-xl text-hitambaznas font-bold">Lampung Utara Makmur</p>
              <span class="text-sm lg:text-base text-hitambaznas font-normal mt-2">Training kewirausahaan untuk dhuafa, bantuan modal kerja bergulir (kelompok/individu).</span>
            </div>
          </div>
        </div>
        <!-- Item Makmur -->
        <div class="flex w-full lg:w-1/2 p-4 lg:p-8">
          <div class="flex flex-col lg:flex-row items-center gap-8 bg-white hover:bg-bgtuapeduli border border-borderpeduli px-8 py-6 rounded-xl shadow-xl transition-all duration-500">
            <div class="flex flex-none items-center justify-center w-28 h-28 rounded-full bg-bgpeduli">
              <img src="{{ asset('assets/img/icon-care.svg') }}" alt="icon-calculator" width="auto" height="60px" class="h-16 w-16">
            </div>
            <div class="flex flex-col self-start">
              <p class="text-lg lg:text-xl text-hitambaznas font-bold">Lampung Utara Peduli</p>
              <span class="text-sm lg:text-base text-hitambaznas font-normal mt-2">Santunan korban bencana alam, santunan fakir lansia dan dhuafa, santunan anak yatim/piatu, santunan untuk muallaf, ghorimin dan ibnu sabil.</span>
            </div>
          </div>
        </div>
        <!-- Item Peduli -->
        <div class="flex w-full lg:w-1/2 p-4 lg:p-8">
          <div class="flex flex-col lg:flex-row items-center gap-8 bg-white hover:bg-bgtuasehat border border-bordersehat px-8 py-6 rounded-xl shadow-xl transition-all duration-500">
            <div class="flex flex-none items-center justify-center w-28 h-28 rounded-full bg-bgsehat">
              <img src="{{ asset('assets/img/icon-health.svg') }}" alt="icon-calculator" width="auto" height="60px" class="h-16 w-16">
            </div>
            <div class="flex flex-col self-start">
              <p class="text-lg lg:text-xl text-hitambaznas font-bold">Lampung Utara Sehat</p>
              <span class="text-sm lg:text-base text-hitambaznas font-normal mt-2">Bantuan pengobatan bagi keluarga fakir-miskin atau dhuafa, khitanan masal bagi anak yatim/piatu dan keluarga miskin.</span>
            </div>
          </div>
        </div>
        <!-- Item Sehat -->
      </div>

    </div>
  </div>
</div>
<!-- Section Program Unggulan -->


<div x-cloak x-data="{ visible: false }" x-intersect="visible = true" id="section-berita" class="w-full
            h-full
            relative
            overflow-hidden
            block
            z-10
						
            bg-baznas-pattern-wave
            bg-center
            bg-auto

            before:content-['']
            before:absolute
            before:inset-0
            before:block
            before:bg-creambaznas
            before:opacity-50
            before:z-[-5]
			">
  <div class="container mx-auto">

    <div class="w-full flex flex-col items-center mx-auto px-4 sm:px-6 lg:px-8 py-20 pb-24 lg:py-28 lg:pb-32 duration-1000 transition-all transform" :class="visible ? 'opacity-100' : 'opacity-0'">
      <div class="w-3/4 lg:w-1/2 mx-auto">
        <h3 class="w-full mx-auto flex items-center text-center overflow-hidden before:h-[4px] after:h-[4px] after:bg-hijaubaznas 
             after:inline-block after:relative after:align-middle after:w-full
             before:bg-hijaubaznas before:inline-block before:relative before:align-middle 
             before:w-full before:right-8 after:left-8 text-2xl lg:text-3xl text-hitambaznas font-semibold whitespace-nowrap p-4">
          Berita Terbaru
        </h3>
      </div>

      <div class="w-full h-full flex flex-row flex-nowrap gap-4 mt-14 pb-10 overflow-x-auto lg:hide-scrollbar" id="horizontal-scroll">
        @foreach ($topNews as $item)
        <div class="w-72 flex flex-col flex-none items-center bg-white border border-gray-100 box-border rounded-xl shadow-xl transition-all duration-300">
          <div class="flex items-center justify-center w-full h-1/2 rounded-t-xl bg-gray-200 overflow-hidden">
            <img src="{{ asset('storage/images/thumbnail/' . $item->thumbnail) }}" alt="Artikel {{ $item->title }}" width="100%" height="100%" class="object-cover object-center h-full w-full" draggable="false">
          </div>
          <div class="w-full flex flex-col px-2.5 mt-2.5">
            <a href="{{ route('post.show', $item->slug) }}">
              <h5 class="text-sm lg:text-base text-hitambaznas hover:text-hijaubaznas font-semibold transition-all duration-300">{{ \Illuminate\Support\Str::limit($item->title, 65, $end='...') }}</h5>
            </a>
            <div class="text-xs lg:text-sm text-hitambaznas font-light mt-2">
              {!! \Illuminate\Support\Str::limit(strip_tags($item->body), 120, $end='...') !!}
            </div>
          </div>
        </div>
        <!-- Item -->
        @endforeach
      </div>

      <a href="{{ route('post.index') }}" class="text-sm lg:text-base text-hijaubaznas font-semibold mt-6 text-center hover:underline transition-all duration-150">Lihat Semua</a>
    </div>
  </div>
</div>
<!-- Section Berita -->

<div class="lightbox" x-cloak x-data="{lightboxOpen: false, imgSrc: ''}" x-show="lightboxOpen" x-transition
  @lightbox.window="lightboxOpen = true; imgSrc = $event.detail; console.log($event.detail)">
  <div class="lightbox-container relative">
    <button x-on:click="lightboxOpen = false" class="absolute top-0 right-0 text-white bg-black/25 rounded-full h-8 w-8 flex items-center justify-center"><i class="fas fa-times"></i></button>
    <img :src="imgSrc" @click.away="lightboxOpen = false" class="w-full" style="height:inherit; object-fit: cover">
  </div>
</div>
<!-- Lightbox -->

<div x-cloak x-data="{ visible: false }" x-intersect="visible = true" id="section-galeri" class="w-full
            h-full
            relative
            overflow-hidden
            block
            z-10
						
            bg-white
			">
  <div class="container mx-auto">

    <div x-data="{ 
            albumId: '', 
            listAlbumImages: [],
            filteredAlbumImages: [],
            init() {
              this.listAlbumImages = JSON.parse('{{ json_encode($topGalleryImages) }}');
              this.filteredAlbumImages = this.listAlbumImages;
            },
            filterImage(categoryAlbum) {
              if (categoryAlbum) {
                this.filteredAlbumImages = this.listAlbumImages.filter((item) => {
                  return item.album_id == categoryAlbum;
                })
              } else {
                this.filteredAlbumImages = this.listAlbumImages
              }
            }
    }"
      class="w-full flex flex-col items-center mx-auto px-4 sm:px-6 lg:px-8 py-20 pb-24 lg:py-28 lg:pb-32 duration-1000 transition-all transform" :class="visible ? 'opacity-100' : 'opacity-0'">
      <div class="w-3/4 lg:w-1/2 mx-auto">
        <h3 class="w-full mx-auto flex items-center text-center overflow-hidden before:h-[4px] after:h-[4px] after:bg-hijaubaznas 
             after:inline-block after:relative after:align-middle after:w-full
             before:bg-hijaubaznas before:inline-block before:relative before:align-middle 
             before:w-full before:right-8 after:left-8 text-2xl lg:text-3xl text-hitambaznas font-semibold whitespace-nowrap p-4">
          Galeri BAZNAS
        </h3>
      </div>

      <div class="w-full h-full flex flex-row justify-center flex-wrap gap-4 mt-4 px-20 lg:px-36">
        <div x-on:click="filterImage('')" class="text-sm lg:text-base text-hitambaznas font-semibold text-center hover:text-hijaubaznas hover:underline transition-all duration-150 cursor-pointer" :class="albumId == '' && '!text-hijaubaznas underline'">All</div>
        @foreach ($topGalleries as $item)
        <div x-on:click="filterImage('{{ $item->id }}')" class="text-sm lg:text-base text-hitambaznas font-semibold text-center hover:text-hijaubaznas hover:underline transition-all duration-150 cursor-pointer" :class="albumId == '{{ $item->id }}' && '!text-hijaubaznas underline'">{{ $item->name }}</div>
        @endforeach
      </div>

      <div class="w-full h-full grid-cols-1 md:grid grid-cols-2 lg:grid-cols-4 gap-4 space-y-4 md:space-y-0 mt-14 pb-10 overflow-hidden">
        <template x-for="itemImage in filteredAlbumImages">
          <div class="w-full h-80 rounded-xl shadow-lg group transition-all duration-300 overflow-hidden" x-on:click="$dispatch('lightbox', itemImage.image)">
            <img :src="itemImage.image" alt="icon-calculator" width="100%" height="100%" class="object-cover object-center h-full w-full group-hover:scale-125 transition-all duration-1000" draggable="false">
          </div>
          <!-- Item -->
        </template>
      </div>

      <a href="{{ route('gallery.index') }}" class="text-sm lg:text-base bg-hijaubaznas text-white px-10 py-2.5 rounded-lg font-semibold mt-6 text-center hover:bg-kuningbaznas1 transition-all duration-500 shadow-lg">Lihat Lainnya</a>

    </div>
  </div>
</div>
<!-- Section Galeri -->
@endsection