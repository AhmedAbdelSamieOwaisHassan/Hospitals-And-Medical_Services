<div>
    @if($selected_conversation)
    <div class="main-content-body main-content-body-chat">
        <div class="main-chat-header">
            <div class="main-img-user">
                @php
                    $imageFilename = $receviverUser->image?->filename;
                    $imageFilename = $imageFilename ? basename($imageFilename) : null;
                    $imageFolder = $receviverUser instanceof \App\Models\Doctor ? 'doctors' : 'patients';
                    $imagePath = $imageFilename
                        ? public_path('Dashboard/img/' . $imageFolder . '/' . $imageFilename)
                        : null;
                    $imageUrl = $imagePath && is_file($imagePath)
                        ? asset('Dashboard/img/' . $imageFolder . '/' . rawurlencode($imageFilename))
                        : asset('Dashboard/img/doctor_default.png');
                @endphp
                <img alt="{{ $receviverUser->name }}" src="{{ $imageUrl }}">
            </div>
            <div class="main-chat-msg-name">
                <h6>{{$receviverUser->name}}</h6>
            </div>
            <nav class="nav">
                <a class="nav-link" href=""><i class="icon ion-md-more"></i></a> <a class="nav-link" data-toggle="tooltip" href="" title="Call"><i class="icon ion-ios-call"></i></a> <a class="nav-link" data-toggle="tooltip" href="" title="Archive"><i class="icon ion-ios-filing"></i></a> <a class="nav-link" data-toggle="tooltip" href="" title="Trash"><i class="icon ion-md-trash"></i></a> <a class="nav-link" data-toggle="tooltip" href="" title="View Info"><i class="icon ion-md-information-circle"></i></a>
            </nav>
        </div><!-- main-chat-header -->
        {{-- <div class="main-chat-body" id="ChatBody"> --}}
           <div class="main-chat-body overflow-auto" id="ChatBody"
     style="height: 450px;">
            <div class="content-inner">

                @foreach($messages as $message)
                <div class="media {{$auth_email == $message->sender_email ?'flex-row-reverse':''}}">
                    <div class="media-body">
                        <div class="main-msg-wrapper right">
                            {{$message->body}}
                        </div>
                        <div>
                            <span>{{ $message->created_at->format('g:i A') }}</span> <a href=""><i class="icon ion-android-more-horizontal"></i></a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

</div>
