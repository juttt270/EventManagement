{{-- filepath: resources/views/Website/Pages/gallery.blade.php --}}
@extends('Layout.website')

@section('content')
<!-- Hero Section -->
<div class="hero-section position-relative mb-5" style=" background-color:rgba(1, 8, 33, 0.82); min-height: 280px;">
    <div class="container h-100 d-flex flex-column justify-content-center align-items-center" style="padding:130px;">
        <h1 class="display-5 fw-bold text-white mt-2" style="letter-spacing:1px;">Gallery</h1>
    </div>
</div>

<div class="container pb-5">
    <div class="row mb-4">
        <div class="col-md-4 mx-auto">
            <select id="categoryFilter" class="form-select" style="border-color:#f82249;">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}">{{ $cat }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 mx-auto mt-2">
            <input type="text" id="searchInput" class="form-control" placeholder="Search by caption..." style="border-color:#f82249;">
        </div>
    </div>
     @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show text-center mt-3" role="alert" style="max-width:400px;margin:auto;">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show text-center mt-3" role="alert" style="max-width:400px;margin:auto;">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    <div class="row g-4" id="mediaGallery">
        @foreach($media as $item)
            @if(Str::startsWith($item->filetype ?? $item->file_type, 'image'))
                <div class="col-lg-3 col-md-4 col-sm-6 media-row" data-category="{{ $item->event->category ?? '' }}">
                    <div class="gallery-img-box position-relative overflow-hidden rounded shadow-sm" style="background:#fff;">
                        <img src="{{ asset('storage/' . ($item->fileurl ?? $item->file_url)) }}" alt="Media" class="img-fluid w-100" style="object-fit:cover; min-height:220px; max-height:220px;">
                        <div class="gallery-hover-overlay position-absolute top-0 start-0 w-100 h-100 d-flex flex-column justify-content-center align-items-center" style="background:rgba(248,34,73,0.85); opacity:0; transition:opacity 0.3s;">
                            <div class="text-white fw-bold mb-2">{{ $item->caption }}</div>
                            <form action="{{ route('gallery.favourite', $item->id) }}" method="POST">
                                @csrf
                                @if(isset($favourites) && in_array($item->id, $favourites))
                                    <button type="button" class="btn btn-sm btn-success px-3" disabled>Saved</button>
                                @else
                                    <button type="submit" class="btn btn-sm btn-light px-3" style="color:#f82249;">Add to Favourite</button>
                                @endif
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
    <script>
    // Filter by category
    document.getElementById('categoryFilter').addEventListener('change', function() {
        let cat = this.value;
        document.querySelectorAll('.media-row').forEach(function(row){
            if(cat === '' || row.dataset.category === cat){
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
    // Search by caption
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let query = this.value.toLowerCase();
        document.querySelectorAll('.media-row').forEach(function(row){
            let caption = row.querySelector('.gallery-hover-overlay .fw-bold').textContent.toLowerCase();
            if(caption.includes(query)){
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
    
    // Hover effect for overlay
    document.querySelectorAll('.gallery-img-box').forEach(function(box){
        box.addEventListener('mouseenter', function(){
            this.querySelector('.gallery-hover-overlay').style.opacity = 1;
        });
        box.addEventListener('mouseleave', function(){
            this.querySelector('.gallery-hover-overlay').style.opacity = 0;
        });
    });
    </script>
   
</div>
<style>
.hero-section {
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}
.gallery-img-box { cursor:pointer; }
.gallery-hover-overlay { pointer-events:auto; }
.gallery-img-box:hover .gallery-hover-overlay { opacity:1 !important; }
</style>
@endsection