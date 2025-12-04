@extends('layouts.app')

@section('content')
<div class="text-center mb-4">
    <h2>Portal Pencarian Sastra</h2>
</div>

<div class="card p-4 shadow-sm">
    <div class="row g-2">
        <div class="col-md-3">
            <select id="source" class="form-select">
                <option value="local">Sastra.org (Lokal)</option>
                <option value="sanskrit_lexicon">Sanskrit Lexicon</option>
                <option value="learnsanskrit">Learn Sanskrit</option>
                <option value="sealang_lib">Sealang Library</option>
                <option value="sealang_ojed">Sealang OJED</option>
            </select>
        </div>
        <div class="col-md-7">
            <input type="text" id="term" class="form-control" placeholder="Cari kata...">
        </div>
        <div class="col-md-2">
            <button id="btnSearch" class="btn btn-primary w-100">Cari</button>
        </div>
    </div>
</div>

<div id="results" class="mt-4"></div>

@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// JAVASCRIPT BARU UNTUK PORTAL (AJAX)
$('#btnSearch').click(function() {
    let term = $('#term').val().trim();
    let source = $('#source').val();
    
    if(!term) {
        alert('Harap masukkan kata yang ingin dicari!');
        return;
    }

    $('#results').html(`
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-3">Sedang mencari di ${$('#source option:selected').text()}...</p>
        </div>
    `);

    $.ajax({
        url: "{{ route('portal.search') }}",
        data: { term: term, source: source },
        success: function(data) {
            let html = '';
            
            if(source == 'local') {
                // Tampilan Data Lokal
                if(data.length > 0) {
                    data.forEach(item => {
                        html += `
                            <div class="card mb-3 shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title text-primary">${item.term}</h5>
                                    <p class="card-text">${item.arti}</p>
                                    <small class="text-muted">
                                        <i class="bi bi-book"></i> Sumber: ${item.sumber || 'Sastra.org'}
                                    </small>
                                </div>
                            </div>
                        `;
                    });
                } else {
                    html = `
                        <div class="alert alert-warning">
                            <strong>Tidak ditemukan!</strong> Kata "${term}" tidak ada di database lokal.
                        </div>
                    `;
                }
            } else {
                // Tampilan Data Eksternal
                if(data.length > 0) {
                    html += `<div class="card shadow-sm mb-3">
                        <div class="card-header bg-primary text-white">
                            <strong>Hasil dari ${$('#source option:selected').text()}</strong>
                        </div>
                        <div class="card-body">`;
                    
                    data.forEach((txt, index) => {
                        // Skip empty lines
                        if(!txt.trim()) {
                            html += '<br>';
                            return;
                        }
                        
                        // Jika line mengandung emoji atau icon, buat lebih prominent
                        if(txt.match(/^[📚🔗⚠️❌]/)) {
                            html += `<p class="mb-2"><strong>${txt}</strong></p>`;
                        } else if(txt.match(/^https?:\/\//)) {
                            html += `<p class="mb-2">
                                <a href="${txt}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    Buka Website <i class="bi bi-box-arrow-up-right"></i>
                                </a>
                            </p>`;
                        } else {
                            html += `<p class="mb-2">${txt}</p>`;
                        }
                    });
                    
                    html += `</div></div>`;
                } else {
                    html = `
                        <div class="alert alert-info">
                            <strong>Tidak ada hasil.</strong> Coba kata lain atau sumber lain.
                        </div>
                    `;
                }
            }
            
            $('#results').html(html || `
                <div class="alert alert-warning">
                    Tidak ditemukan hasil untuk "${term}"
                </div>
            `);
        },
        error: function(xhr) {
            $('#results').html(`
                <div class="alert alert-danger">
                    <strong>Error!</strong> Gagal melakukan pencarian. 
                    Silakan coba lagi atau pilih sumber lain.
                </div>
            `);
        }
    });
});

// Enter key untuk search
$('#term').keypress(function(e) {
    if(e.which == 13) {
        $('#btnSearch').click();
    }
});
</script>
@endsection