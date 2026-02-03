@extends('layouts.main')
@section('title'){{txt('title_contacts')}}@endsection
@section('description'){{txt('seo_description_contacts')}}@endsection
@section('keywords'){{txt('seo_keywords_contacts')}}@endsection
@section('canonical'){{txt('seo_canonical_contacts')}}@endsection
@section('content')
    <div class="container-fluid" style="padding-left: 0; padding-right: 0;">
        {{-- content --}}
        <div class="container-fluid" style="padding-left: 0; padding-right: 0; margin-top: -1px;">
	    	{{-- <img class="scrollReveal2" src="{{ asset('images/Untitled-1.jpg') }}" style="width:100%;"> --}}
	    </div>
        <div class="container">
            <div class="row" style="margin-top: 10px;">
				<div class="col-sm-3 text-center">
					<i class="fa fa-info-circle text-center scrollReveal1" style="font-size: 80pt; color: #b0b51a;"></i>
					<p class="title2 text-center" style="font-size: 23pt;">{{ txt('tmodel_contacts_heading2_company') }}</p>
					<p class="text-center" style="font-size: 14pt;">
						SIA “CERĪBA-DVG” <br>
						Reģ.Nr.: 40003079314 <br>
						<!--PVN.Nr.: LV40003079314 <br>-->
						<!--Jur.adrese: Rīga, Daugavgrīvas šoseja 9a; LV-1016-->
					</p>
				</div>
				<div class="col-sm-3 text-center">
					<i class="fa fa-phone text-center scrollReveal1" style="font-size: 80pt; color: #b0b51a;"></i>
					<p class="title2 text-center" style="font-size: 23pt;">{{ txt('tmodel_contacts_page_heading2_phone') }}</p>
					<p class="text-center" style="font-size: 14pt;">
						+371 29613149 <br>
						<!--+371 12345678-->
					</p>
				</div>
				<div class="col-sm-3 text-center">
					<i class="fa fa-envelope-o text-center scrollReveal2" style="font-size: 80pt; color: #b0b51a;"></i>
					<p class="title2 text-center" style="font-size: 23pt;">{{ txt('tmodel_contacts_page_heading2_email') }}</p>
					<p class="text-center" style="font-size: 14pt;">
						ceriba-dvg@inbox.lv <br>
					</p>
				</div>
				<div class="col-sm-3 text-center">
					<i class="fa fa-map-marker text-center scrollReveal1" style="font-size: 80pt; color: #b0b51a;"></i>
					{{-- <p class="title2 text-center" style="font-size: 23pt;">{{ txt('aaa') }}</p> --}}
					<p class="title2 text-center" style="font-size: 23pt;">{{ txt('tmodel_contacts_page_heading2_address') }}</p>
					<p class="text-center" style="font-size: 14pt;">
						Daugavgrīvas šoseja 9a<br>
						Bolderāja, Rīga, LV-1016
					</p>
				</div>

				<div class="col-xs-12">
					<iframe class="scrollReveal2" style="border: 5px solid #b0b51a; border-radius: 10px;" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2171.8707591120524!2d24.052634951780618!3d57.019518680817434!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x46eec5bbf0d6a381%3A0x8fa76f8477289590!2sDaugavgr%C4%ABvas+%C5%A1oseja+9A%2C+Kurzemes+rajons%2C+R%C4%ABga%2C+LV-1016!5e0!3m2!1sen!2slv!4v1510679261043" width="100%" height="450" frameborder="0" style="border:0" allowfullscreen></iframe>
				</div>



            </div>
        </div>
    </div>
@endsection

@section('scripts')

@endsection
