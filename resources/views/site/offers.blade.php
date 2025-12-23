@extends('master')
@section('content')
    <header class="project-header">
        <div class="container">
            <h1><i class="fas fa-file-invoice-dollar"></i> العروض المقدمة على المشروع</h1>
        </div>
    </header>

    <div class="container">
        {{-- {{ dd($project->title) }} --}}
        <div class="project-info">
            <h2 class="project-title"><i class="fas fa-paint-brush"></i>{{ $project->title }}</h2>
            <p class="project-description">
                {{ $project->description }}
            </p>
            <div class="project-meta">
                <div class="meta-item"><i class="fas fa-money-bill"></i> {{ $project->budget }}</div>
                <div class="meta-item"><i class="fas fa-clock"></i> {{ $project->deadline }}</div>
                <div class="meta-item"><i class="fas fa-briefcase"></i> 3 عروض</div>
                <span class="project-category">تصميم جرافيك</span>

            </div>
        </div>
        @if ($guard == 'freelancer')
            <div class="add d-flex justify-content-end p-2" >
                <button class="btn text-white" style="background-color:#7212df " data-bs-toggle="modal" data-bs-target="#AddModal"><i
                        class="bi bi-plus-circle"></i> اضافة عرض </button>
            </div>
        @endif

        <div class="layout">
            <main class="bids-section">
                <div class="section-header">
                    <h2><i class="fas fa-file-alt"></i> العروض المقدمة</h2>
                    <div class="sort-container">
                        <label for="sort"><i class="fas fa-sort"></i> ترتيب حسب:</label>
                        <select id="sort">
                            <option>الأحدث</option>
                            <option>الأقل سعراً</option>
                            <option>الأقصر مدة</option>
                            <option>الأعلى تقييماً</option>
                        </select>
                    </div>
                </div>

                <div class="bids-container">
                    @foreach ($project->proposals as $pro)
                        <div class="bid-card">
                            <div class="bid-header">
                                <div class="bid-user">
                                    <div class="user-avatar">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div class="user-info">
                                        <h3>{{ $pro->freelancer->fullname }}</h3>
                                        <div class="user-rating">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star-half-alt"></i>
                                            <span>(4.5)</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="bid-price">{{ $pro->bid_amount }}$</div>
                            </div>

                            <div class="bid-details">
                                <div class="bid-detail">
                                    <span class="detail-label">المدة المتوقعة</span>
                                    <span class="detail-value">{{ $pro->delivery_time }}</span>
                                </div>

                                
                                <div class="bid-detail">
                                    <span class="detail-label">عدد التعديلات</span>
                                    <span class="detail-value"> __({{ $pro->count_edit }}) </span>
                                </div>
                                <div class="bid-detail">
                                    <span class="detail-label">المشاريع المنجزة</span>
                                    <span class="detail-value">{{ $pro->freelancer->completed_projects }}</span>
                                </div>
                            </div>

                            <div class="bid-message">
                                {{ $pro->presentation_text }}
                            </div>
                           <div class="file-download-section mb-3">
    <div class="d-flex align-items-center justify-content-between bg-light p-3 rounded border">
        <div class="d-flex align-items-center">
            <i class="fas fa-file-pdf text-success fs-4 me-3"></i>
            <div>
                <h6 class="mb-1 text-truncate" style="max-width: 250px;">
                    {{ basename($pro->fils_proposal) }}
                </h6>
              
            </div>
        </div>
        <a href="{{ asset('storage/'.$pro->fils_proposal) }}" 
           download="{{ basename($pro->fils_proposal) }}"
           class="btn btn-outline-primary btn-sm">
            <i class="fas fa-download me-1"></i> 
        </a>
    </div>
</div>
                            <div class="bid-actions">
                                @if ($guard == 'web')
                                    <button class="btn-action btn-accept"><i class="fas fa-check-circle"></i> قبول
                                        العرض</button>
                                    <button class="btn-action btn-reject"><i class="fas fa-times-circle"></i> رفض
                                        العرض</button>
                                    <button class="btn-action"><i class="fas fa-envelope"></i> مراسلة</button>
                                @elseif ( auth()->guard('freelancer')->user())
                                 <form action="{{ route('freelancer.proposal.delete',$pro->id) }}" method="POST" id="formDelete">
                                    @csrf
                                    @method('DELETE')
                               
                                     <button type="submit" class="btn-action btn-danger text-white">
                                        <i class="bi bi-trash3-fill"></i>
                                         حذف العرض</button>
                                </form>
                                   
                                @endif
                               
                            </div>
                        </div>
                    @endforeach
                </div>
{{-- add proposal  --}}
                <div class="modal fade p-3" id="AddModal" tabindex="-1">
                    <div class="modal-dialog modal modal-dialog-centered">
                        <div class="modal-content add-bid-section">
                            <div class="modal-header">
                                <div class="form-header">
                                    <i class="fas fa-plus-circle"></i>
                                    <h2>إضافة عرض جديد</h2>
                                </div>
                            </div>
                            <form id="bidForm" method="POST" action="{{ route('freelancer.proposal.store') }}"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="form-row">
                                    <div class="form-group">
                                        <input type="hidden" name="projectID" value="{{ $project->id }}">
                                        <label for="bidAmount"><i class="fas fa-money-bill-wave"></i> قيمة العرض
                                            ($)</label>
                                        <input class="form-control" type="number" name="bidAmount" id="bidAmount"
                                            min="100" max="1000" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="bidDuration"> المدة المتوقعة (الايام )</label>
                                        <input class="form-control" type="number" name="bidDuration" id="bidDuration"
                                            placeholder="عدد الأيام اللازمة">

                                    </div>

                                </div>

                                <div class="form-group">
                                    <label for="bidMessage"><i class="fas fa-comment-alt"></i> رسالة العرض</label>
                                    <textarea class="form-control" name="bidMessage" id="bidMessage"
                                        placeholder="صف عرضك، خبراتك السابقة، ولماذا أنت الأنسب لهذا المشروع..." required></textarea>
                                </div>


                                <div class="form-group">
                                    <label for="revisions"><i class="fas fa-sync-alt"></i> عدد التعديلات
                                        المتاحة</label>
                                    <select id="revisions" name="revisions" required>
                                       @foreach ($countEdits as $value => $key)
                                           <option value="{{ $value }}">{{ $key }}</option>
                                       @endforeach
                                        
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="deliverables"><i class="fas fa-file-download"></i> الملفات
                                        المرفقة</label>
                                    <input type="file" id="deliverables" name="file_proposal">
                                </div>


                                <button type="submit" class="btn-submit"><i class="fas fa-paper-plane"></i> تقديم
                                    العرض</button>
                            </form>
                        </div>
                    </div>
                </div>
        </div>
        </main>
    </div>
    </div>
@endsection
