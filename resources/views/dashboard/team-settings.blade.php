  
      @include('dashboard/layouts/app')
          <div class="container-scroller">
            @include('dashboard/layouts/header')
                    <div class="container-fluid page-body-wrapper"style="background-color: #f4f6f9; padding: 0px 0px;min-height: 100vh;margin-left:0px;">
            @include('dashboard/layouts/sidebar')       
              <div class="main-panel">
                  <div class="content-wrapper">
                        @php
    $team = json_decode($settings->meta ?? '{}', true);
    $members = $team['members'] ?? [];
@endphp

                          <div class="container mt-4" style="max-width: 950px;">
                                  <div class="card shadow-lg border-0 rounded-4">
                                          <div class="card-header text-white"
                                              style="background: linear-gradient(135deg,#4B49AC,#6C63FF)">
                                              <h5 class="mb-0">⭐ Why Choose Section</h5>
                                          </div>
                                          <div class="card-body">
                                            @if(session('success'))
                                              <div class="alert alert-success small">{{ session('success') }}</div>
                                              @endif

                                            <form action="{{ route('update.team') }}" method="POST" enctype="multipart/form-data">
                                                @csrf
                                                @method('POST')
                                                  <div class="mb-3">
                                                      <label class="form-label small">Main Title</label>
                                                      <input type="text" name="title" placeholder="Title" value="{{$team['title'] ?? '' }}">
                                                  </div>
                                                  <div class="mb-4">
                                                      <label class="form-label small">Subtitle</label>
                                                      <input type="text" name="subtitle" placeholder="Subtitle" value="{{ $team['subtitle'] ?? '' }}">           
                                                                                    
                                    <h4>Team Members</h4>

                                    <div id="members-wrapper">
                                    @foreach($members as $i => $member)
                                    <div class="member-item row mb-3 align-items-center">

                                        <!-- Name -->
                                        <div class="col-md-3">
                                            <input type="text"
                                                name="members[{{ $i }}][name]"
                                                value="{{ $member['name'] ?? '' }}"
                                                placeholder="Name"
                                                class="form-control">
                                        </div>

                                        <!-- Role -->
                                        <div class="col-md-3">
                                            <input type="text"
                                                name="members[{{ $i }}][role]"
                                                value="{{ $member['role'] ?? '' }}"
                                                placeholder="Role"
                                                class="form-control">
                                        </div>

                                        <!-- Color -->
                                        <div class="col-md-2">
                                            <input type="color"
                                                name="members[{{ $i }}][bg_color]"
                                                value="{{ $member['bg_color'] ?? '#ffffff' }}"
                                                class="form-control">
                                        </div>

                                        <!-- Image -->
                                        <div class="col-md-3">
                                            <input type="file"
                                                name="members[{{ $i }}][image]"
                                                class="form-control">

                                            <input type="hidden"
                                                name="members[{{ $i }}][existing_image]"
                                                value="{{ $member['image'] ?? '' }}">

                                            @if(!empty($member['image']))
                                                <img src="{{ asset('uploads/team/'.$member['image']) }}" width="50" class="mt-1">
                                            @endif
                                        </div>

                                        <!-- Remove -->
                                        <div class="col-md-1">
                                            <button type="button"
                                                class="btn custom-btn btn-sm  ms-2"
                                                onclick="removeMember(this)">✖</button>
                                        </div>

                                    </div>
                                    @endforeach

                                    </div>

                                    <button type="button" onclick="addMember()" class="btn custom-btn btn-sm px-4">
                                        ➕ Add Member
                                    </button>

                                                        <div class="text-end">
    <button class="btn custom-btn btn-sm px-4" id="saveBtn">💾 Save Changes</button>
</div>
                                                    </form>
                                                    </div>
                                                  </div>
                                            </form>
                                  </div>
                          </div>
                  </div>   
              </div>        
          </div>
