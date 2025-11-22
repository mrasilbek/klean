<x-layouts.main>
    <x-slot:title>
        Postni o'zgartirish #{{ $post->id }}
    </x-slot:title>

    <x-page-header>
        
        Postni o'zgartirish #{{ $post->id }}
    </x-page-header>

      <div class="row">

        <div class="col-lg-7 mb-5 mb-lg-0">
            <div class="contact-form"> 
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="{{ route('posts.store') }} method='POST" enctype ="">
                    @csrf
                    <div class="form-row">
                        <div class="col-sm-6 control-group">
                            <input type="text" class="form-control p-4" name="title" placeholder="Sarlavha" required=""
                                data-validation-required-message="Please enter your name" />
                            <p class="help-block text-danger"></p>
                        </div>
                        <div class="col-sm-6 control-group">
                            <input type="file" class="form-control p-4" id="Subject" placeholder="Rasm"
                                required="required" data-validation-required-message="Please enter your email" />
                            <p class="help-block text-danger"></p>
                        </div>
                    </div>
                    <div class="control-group">
                        <input type="text" class="form-control p-4" name="title" placeholder="Qisqacha mazmuni"
                            required="" data-validation-required-message="Please enter a subject" />
                        <p class="help-block text-danger"></p>
                    </div>
                    <div class="control-group">
                        <textarea class="form-control p-4" rows="6" name="content" placeholder="Ma'qola" required=""
                            data-validation-required-message="Please enter your message"></textarea>
                        <p class="help-block text-danger"></p>
                    </div>
                    <div>
                        <button class="btn btn-primary btn-block py-3 px-5" type="submit"
                            id="sendMessageButton">Saqlash</button>
                    </div>
                </form>
            </div>
            {{-- </div> --}}
        {{-- </div> --}}
        
 </x-layouts.main>