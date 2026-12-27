@extends('admin.layouts.admin')

@section('title', 'Site Settings')
@section('breadcrumb')
<li class="breadcrumb-item active">Settings</li>
@endsection

@section('content')
<div class="mb-4">
    <h4 style="font-family:'Syne',sans-serif;font-weight:700;margin:0">Site Settings</h4>
    <p style="color:var(--text-muted);font-size:0.85rem;margin:0">Configure your portfolio website content and appearance</p>
</div>

<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="form-admin">
    @csrf @method('PUT')

    <!-- Nav Tabs -->
    <ul class="nav nav-tabs mb-4" style="border-color:var(--border-color)">
        @foreach(['personal'=>'<i class="bi bi-person"></i> Personal','contact'=>'<i class="bi bi-telephone"></i> Contact','social'=>'<i class="bi bi-share"></i> Social','seo'=>'<i class="bi bi-search"></i> SEO','appearance'=>'<i class="bi bi-palette"></i> Appearance'] as $tab => $label)
        <li class="nav-item">
            <a class="nav-link {{ $loop->first ? 'active' : '' }}" data-bs-toggle="tab" href="#tab-{{ $tab }}"
               style="color:var(--text-muted);border-color:transparent">
                {!! $label !!}
            </a>
        </li>
        @endforeach
    </ul>

    <div class="tab-content">
        <!-- Personal -->
        <div class="tab-pane fade show active" id="tab-personal">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="admin-card">
                        <div class="admin-card-header"><h6>Profile Photo</h6></div>
                        <div class="admin-card-body text-center">
                            <div style="width:120px;height:120px;border-radius:50%;overflow:hidden;margin:0 auto 1rem;border:3px solid var(--accent-primary)">
                                @php $avatar = $settings['avatar'] ?? null; @endphp
                                @if($avatar)
                                <img src="{{ asset('storage/'.$avatar) }}" alt="Avatar" style="width:100%;height:100%;object-fit:cover">
                                @else
                                <div style="width:100%;height:100%;background:var(--gradient-primary);display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-size:2rem;font-weight:700;color:#fff">
                                    {{ strtoupper(substr($settings['owner_name'] ?? 'A', 0, 1)) }}
                                </div>
                                @endif
                            </div>
                            <input type="file" name="avatar" class="form-control" accept="image/*">
                            <p class="text-muted small mt-2">Square image recommended, min 300x300px</p>
                        </div>
                    </div>
                    <div class="admin-card mt-3">
                        <div class="admin-card-header"><h6>CV / Resume</h6></div>
                        <div class="admin-card-body">
                            <input type="file" name="cv_file" class="form-control" accept=".pdf,.doc,.docx">
                            @if(!empty($settings['cv_file']))
                            <p class="text-muted small mt-2">Current: <a href="{{ asset('storage/'.$settings['cv_file']) }}" target="_blank" style="color:var(--accent-primary)">Download CV</a></p>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="admin-card">
                        <div class="admin-card-header"><h6>Personal Information</h6></div>
                        <div class="admin-card-body">
                            <div class="row g-3">
                                @foreach([
                                    ['site_name','Site Name','My Portfolio','text'],
                                    ['owner_name','Full Name','Your Name','text'],
                                    ['designation','Designation','Full Stack Developer','text'],
                                    ['years_experience','Years of Experience','3','number'],
                                    ['clients_count','Clients Count','15','number'],
                                    ['technologies_count','Technologies Count','20','number'],
                                    ['location','Location','Dhaka, Bangladesh','text'],
                                    ['languages','Languages','Bengali, English','text'],
                                ] as [$key, $label, $placeholder, $type])
                                <div class="col-md-6">
                                    <label>{{ $label }}</label>
                                    <input type="{{ $type }}" name="{{ $key }}" class="form-control"
                                           value="{{ old($key, $settings[$key] ?? '') }}" placeholder="{{ $placeholder }}">
                                </div>
                                @endforeach
                                <div class="col-12">
                                    <label>About Title</label>
                                    <input type="text" name="about_title" class="form-control" value="{{ old('about_title', $settings['about_title'] ?? '') }}" placeholder="Full Stack Laravel Developer">
                                </div>
                                <div class="col-12">
                                    <label>Biography</label>
                                    <textarea name="about_bio" class="form-control" rows="5">{{ old('about_bio', $settings['about_bio'] ?? '') }}</textarea>
                                </div>
                                <div class="col-12">
                                    <label>Hero Roles (comma-separated, for typing animation)</label>
                                    <input type="text" name="hero_roles" class="form-control" value="{{ old('hero_roles', $settings['hero_roles'] ?? '') }}" placeholder="Laravel Developer, PHP Expert, Full Stack Engineer">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact -->
        <div class="tab-pane fade" id="tab-contact">
            <div class="admin-card">
                <div class="admin-card-header"><h6>Contact Details</h6></div>
                <div class="admin-card-body">
                    <div class="row g-3">
                        @foreach([
                            ['contact_email','Email Address','email@example.com'],
                            ['contact_phone','Phone Number','+880 1700-000000'],
                            ['whatsapp','WhatsApp Number','+8801700000000'],
                            ['location','Location','Dhaka, Bangladesh'],
                            ['map_embed','Google Maps Embed URL','https://www.google.com/maps/embed?pb=...'],
                        ] as [$key, $label, $ph])
                        <div class="col-md-6">
                            <label>{{ $label }}</label>
                            <input type="text" name="{{ $key }}" class="form-control"
                                   value="{{ old($key, $settings[$key] ?? '') }}" placeholder="{{ $ph }}">
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Social -->
        <div class="tab-pane fade" id="tab-social">
            <div class="admin-card">
                <div class="admin-card-header"><h6>Social Media Links</h6></div>
                <div class="admin-card-body">
                    <div class="row g-3">
                        @foreach([
                            ['github_url','bi bi-github','GitHub URL','https://github.com/yourusername'],
                            ['linkedin_url','bi bi-linkedin','LinkedIn URL','https://linkedin.com/in/yourusername'],
                            ['facebook_url','bi bi-facebook','Facebook URL','https://facebook.com/yourusername'],
                            ['twitter_url','bi bi-twitter-x','Twitter/X URL','https://twitter.com/yourusername'],
                            ['instagram_url','bi bi-instagram','Instagram URL','https://instagram.com/yourusername'],
                        ] as [$key, $icon, $label, $ph])
                        <div class="col-md-6">
                            <label><i class="{{ $icon }}"></i> {{ $label }}</label>
                            <input type="url" name="{{ $key }}" class="form-control"
                                   value="{{ old($key, $settings[$key] ?? '') }}" placeholder="{{ $ph }}">
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- SEO -->
        <div class="tab-pane fade" id="tab-seo">
            <div class="admin-card">
                <div class="admin-card-header"><h6>SEO Settings</h6></div>
                <div class="admin-card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label>Meta Title</label>
                            <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title', $settings['meta_title'] ?? '') }}" placeholder="Your Name - Full Stack Laravel Developer">
                        </div>
                        <div class="col-12">
                            <label>Meta Description</label>
                            <textarea name="meta_description" class="form-control" rows="3">{{ old('meta_description', $settings['meta_description'] ?? '') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label>Meta Keywords</label>
                            <input type="text" name="meta_keywords" class="form-control" value="{{ old('meta_keywords', $settings['meta_keywords'] ?? '') }}" placeholder="Laravel developer, PHP, web development...">
                        </div>
                        <div class="col-md-6">
                            <label>Google Analytics ID</label>
                            <input type="text" name="google_analytics_id" class="form-control" value="{{ old('google_analytics_id', $settings['google_analytics_id'] ?? '') }}" placeholder="G-XXXXXXXXXX">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Appearance -->
        <div class="tab-pane fade" id="tab-appearance">
            <div class="admin-card">
                <div class="admin-card-header"><h6>Appearance Settings</h6></div>
                <div class="admin-card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label>Footer Text</label>
                            <input type="text" name="footer_text" class="form-control" value="{{ old('footer_text', $settings['footer_text'] ?? '') }}" placeholder="© 2024 Your Name. All rights reserved.">
                        </div>
                        <div class="col-md-6">
                            <label>Copyright Text</label>
                            <input type="text" name="copyright_text" class="form-control" value="{{ old('copyright_text', $settings['copyright_text'] ?? '') }}">
                        </div>
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input type="checkbox" name="maintenance_mode" id="maintenance_mode" class="form-check-input" value="1"
                                       {{ !empty($settings['maintenance_mode']) ? 'checked' : '' }}>
                                <label for="maintenance_mode" class="form-check-label">Maintenance Mode</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary-custom">
            <i class="bi bi-check2-circle"></i> Save All Settings
        </button>
    </div>
</form>
@endsection
