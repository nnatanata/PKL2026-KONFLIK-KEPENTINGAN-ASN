<div id="dokumen-tab" class="tab-pane">
    @if($dokumen->count() > 0)
        <div class="document-list">
            @foreach($dokumen as $doc)
            @php
                // nama_file_aktual berisi path: "dokumen_aktual/namafile.pdf"
                // ambil nama file bersih dan extension dari nama file asli
                $fileName  = basename($doc->nama_file_aktual);
                $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                // fallback: jika extension kosong, coba dari mime type
                if (!$extension) {
                    $mimeToExt = [
                        'application/pdf' => 'pdf',
                        'image/jpeg' => 'jpg',
                        'image/png' => 'png',
                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
                    ];
                    $extension = $mimeToExt[$doc->tipe_doc] ?? '';
                }

                switch($extension) {
                    case 'pdf':
                        $iconClass = 'bi-file-earmark-pdf';
                        $iconColor = '#dc3545';
                        break;
                    case 'jpg': case 'jpeg': case 'png': case 'gif':
                        $iconClass = 'bi-file-earmark-image';
                        $iconColor = '#0d6efd';
                        break;
                    case 'docx': case 'doc':
                        $iconClass = 'bi-file-earmark-word';
                        $iconColor = '#0066cc';
                        break;
                    case 'xlsx': case 'xls':
                        $iconClass = 'bi-file-earmark-excel';
                        $iconColor = '#217346';
                        break;
                    default:
                        $iconClass = 'bi-file-earmark';
                        $iconColor = '#6c757d';
                }
            @endphp
            <div class="document-item">
                <div class="document-info-wrapper">
                    <div class="document-icon">
                        <i class="bi {{ $iconClass }}" style="color: {{ $iconColor }}"></i>
                    </div>
                    <div class="document-info">
                        <div class="filename">{{ $fileName }}</div>
                        <div class="file-meta">
                            <span class="file-type-badge">{{ strtoupper($extension ?: 'FILE') }}</span>
                            <span class="file-date">
                                <i class="bi bi-clock"></i>
                                {{ \Carbon\Carbon::parse($doc->created_at)->format('d M Y, H:i') }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="document-actions">
                    <button class="btn-doc-action btn-view"
                            onclick="viewDocument({{ $doc->id }}, '{{ addslashes($fileName) }}', '{{ $extension }}')"
                            title="Lihat Dokumen">
                        <i class="bi bi-eye"></i>
                        <span>Lihat</span>
                    </button>
                    <a href="{{ route('verifikator.dokumen-aktual.download', $doc->id) }}"
                       class="btn-doc-action btn-download"
                       title="Download Dokumen">
                        <i class="bi bi-download"></i>
                        <span>Download</span>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <h5>Tidak Ada Dokumen</h5>
            <p>Belum ada dokumen pendukung yang diunggah untuk laporan ini.</p>
        </div>
    @endif
</div>