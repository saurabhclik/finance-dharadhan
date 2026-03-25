    <section class="team-section">
            <div class="container">
                    <h2 class="team-title">{{$team['title'] ?? '' }}</h2>
                    <p class="team-subtitle">
                        {{ $team['subtitle'] ?? '' }}
                    </p>
                  <div class="row g-4">
    @foreach($members as $index => $member)
        <div class="col-lg-3 col-md-6">

            <div class="team-card" 
                 style="background-color: {{ $member['bg_color'] ?? '#ffffff' }};">
                
           <img src="{{ !empty($member['image']) 
    ? asset('uploads/team/'.$member['image']) 
    : asset('images/1.png') }}" 
    width="80">
        </div>
            <div class="team-name">
                {{ $member['name'] ?? 'No Name' }}
            </div>

            <div class="team-role">
                {{ $member['role'] ?? '' }}
            </div>

        </div>
    @endforeach
</div>


            </div>
    </section>