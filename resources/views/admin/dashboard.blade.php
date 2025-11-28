@extends('admin.template.layout')
@section('header')
<link href="{{ asset('') }}admin-assets/assets/css/support-chat.css" rel="stylesheet" type="text/css" />
<link href="{{ asset('') }}admin-assets/plugins/maps/vector/jvector/jquery-jvectormap-2.0.3.css" rel="stylesheet"
   type="text/css" />
<link href="{{ asset('') }}admin-assets/plugins/charts/chartist/chartist.css" rel="stylesheet" type="text/css">
<link href="{{ asset('') }}admin-assets/assets/css/default-dashboard/style.css" rel="stylesheet" type="text/css" />

@stop
@section('content')
<style>
   .home-section footer {
   bottom: auto !important;
   }

   @media(min-width:992px){
      .custom-pr{
         padding-right: 5px;
      }
      .custom-pl{
         padding-left: 5px;
      }
   }
   
   .icon-card .icon {
        max-width: 60px;
        height: 60px;
        min-width: 60px;
        font-size: 36px;
        background: transparent !important;
        padding: 0 !important;
    }
    .icon-card {
        padding: 15px 20px;
    }
    .graph-card{
        position: absolute;
        right: 0;
        bottom: -20px;
    }
    .icon-card{
        position: relative;
        min-height: 150px;
    }
    
    .dashboard-item-cards{
        display: flex;
        align-item: center;
        gap: 15px;
    }
    .dashboard-item-cards li{
        width: calc(20% - 15px);
        list-style-type: none;
    }
    
    @media(max-width:991px){
        .dashboard-item-cards{
            flex-wrap: wrap;
        }
        .dashboard-item-cards li{
            width: calc(33.33% - 15px);
        }
    }
    @media(max-width:767px){
        .dashboard-item-cards li{
            width: calc(50% - 15px);
        }
    }
    
    @media(max-width:560px){
        .dashboard-item-cards li{
            width: 100%;
        }
    }
    
    .dashboard-item-cards img,
    .dashboard-item-cards svg{
        width: 60px !important;
    }
    
    .card canvas{
        box-shadow: none !important;
    }
    .card canvas.custom-card{
        min-height: 300px;
    }
    
</style>

    
<ul class="dashboard-item-cards">

       <li>
          <a href="{{ url('admin/customers') }}" class="icon-card height-100 align-items-center" style="height:100%; display: flex; align-items: center; justify-content: space-between; gap: 20px;">
              <div style="height:100%; display: flex;  align-items: center; gap: 20px; flex: 1 1;">
                <div class="icon orange m-0">
                    <!--<i class="fa-solid fa-file-invoice"></i>-->
                    <img src="{{ asset('') }}admin-assets/assets/img/staff.png" class="img-fluid">
              </div>
             <div class="content m-0">
                   <h6 class="mb-0">Customers</h6>
                   <h2>{{$customers}}</h2>
             </div>
             </div>
             
             
          </a>
       </li>
       <li>
          <a href="{{ url('admin/technician') }}" class="icon-card height-100 align-items-center" style="height:100%; display: flex; align-items: center; justify-content: space-between; gap: 20px;">
              <div style="height:100%; display: flex;  align-items: center; gap: 20px; flex: 1 1;">
                 
                 <div class="icon success m-0">
                    <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path fill="#e4ebf0" d="m285.09 328-25.87 56.92L256 392l-3.22-7.08L226.91 328z" opacity="1" data-original="#e4ebf0"></path><path fill="#5380c0" d="m226.91 328 25.87 56.92L200 400v-96h16zM312 304v96l-52.78-15.08L285.09 328 296 304z" opacity="1" data-original="#5380c0"></path><path fill="#a1bfea" d="M344 80v24H168V72a48 48 0 0 1 40-47.33V48a32 32 0 0 0 32 32zM456 448v40H56v-56a128.008 128.008 0 0 1 72-115.13V320a128 128 0 0 0 128 128z" opacity="1" data-original="#a1bfea" class=""></path><path fill="#5380c0" d="M168 184h-8a16 16 0 0 1-16-16v-16a16 16 0 0 1 16-16h8zM368 152v16a16 16 0 0 1-16 16h-8v-48h8a16 16 0 0 1 16 16zM296 270.4V304l-10.91 24h-58.18L216 304v-33.6a88.133 88.133 0 0 0 80 0z" opacity="1" data-original="#5380c0"></path><path fill="#a1bfea" d="M329.76 240A88 88 0 0 1 168 192v-48a153.63 153.63 0 0 0 32-3.43V176a64 64 0 0 0 64 64zM488 243.34A39.989 39.989 0 0 1 464 280v-28.66a16 16 0 0 0-32 0V280a40 40 0 0 1 0-73.32V97.66a40 40 0 0 1 0-73.32V53a16 16 0 0 0 16 16v123a32 32 0 0 0 32 32h3.01a39.721 39.721 0 0 1 4.99 19.34zM88 248v32H24v-72l16-16-16-16v-24h32v64a32 32 0 0 0 32 32zM72 24v40L56 80 40 64V24z" opacity="1" data-original="#a1bfea" class=""></path><g fill="#12245c"><path d="M243.578 239.155 256 232.944l12.422 6.211 7.156-14.31-16-8a8 8 0 0 0-7.156 0l-16 8zM288 176a8.009 8.009 0 0 1 8 8h16a24 24 0 0 0-48 0h16a8.009 8.009 0 0 1 8-8zM231.03 183.34h16a23.03 23.03 0 1 0-46.06 0h16a7.03 7.03 0 1 1 14.06 0zM224 64h64v16h-64z" fill="#12245c" opacity="1" data-original="#12245c" class=""></path><path d="M328 296h-24v-20.862A95.6 95.6 0 0 0 352 192a24.027 24.027 0 0 0 24-24v-16a24.027 24.027 0 0 0-24-24V72a56.064 56.064 0 0 0-56-56h-80a56.064 56.064 0 0 0-56 56v56a24.027 24.027 0 0 0-24 24v16a24.027 24.027 0 0 0 24 24 95.6 95.6 0 0 0 48 83.138V296h-24c-74.991 0-136 61.009-136 136v56a8 8 0 0 0 8 8h400a8 8 0 0 0 8-8v-56c0-74.991-61.009-136-136-136zm-120 16h2.849l30.808 67.778L208 389.394zm16-29.49a96.005 96.005 0 0 0 64 0v19.757L279.94 320h-47.88L224 302.267zm32 90.16L239.332 336h33.336zM301.151 312H304v77.394l-33.657-9.616zM176 112h160v23.769c-17.667-1.014-32.09-5.207-45.007-8.966C278.971 123.3 267.616 120 256 120s-22.971 3.3-34.993 6.8c-12.917 3.759-27.34 7.952-45.007 8.966zm184 40v16a8.009 8.009 0 0 1-8 8v-32a8.009 8.009 0 0 1 8 8zM216 32h80a40.045 40.045 0 0 1 40 40v24H176V72a40.045 40.045 0 0 1 40-40zm-56 144a8.009 8.009 0 0 1-8-8v-16a8.009 8.009 0 0 1 8-8zm16 16v-40.208c19.806-1 35.472-5.551 49.477-9.626C236.846 138.857 246.665 136 256 136s19.154 2.857 30.523 6.166c14 4.075 29.671 8.625 49.477 9.626V192a80 80 0 1 1-160 0zM64 432a120.136 120.136 0 0 1 120-120h8v88a8 8 0 0 0 10.2 7.692l45.8-13.086V480H136v-64h-16v64H64zm384 48h-56v-64h-16v64H264v-85.394l45.8 13.086A8 8 0 0 0 320 400v-88h8a120.136 120.136 0 0 1 120 120z" fill="#12245c" opacity="1" data-original="#12245c" class=""></path><path d="M288 432h64v16h-64zM472 201.772v-99.2a48 48 0 0 0-4.8-85.56A8 8 0 0 0 456 24.34V53a8 8 0 0 1-16 0V24.34a8 8 0 0 0-11.2-7.332 48 48 0 0 0-4.8 85.56v99.2a48 48 0 0 0 4.8 85.56A8 8 0 0 0 440 280v-28.66a8 8 0 0 1 16 0V280a8 8 0 0 0 11.2 7.332 48 48 0 0 0 4.8-85.56zm0 62.733V251.34a24 24 0 0 0-48 0v13.165a32 32 0 0 1 11.2-50.494 8 8 0 0 0 4.8-7.331V97.66a8 8 0 0 0-4.8-7.33 32 32 0 0 1-11.2-50.5V53a24 24 0 0 0 48 0V39.834a32 32 0 0 1-11.2 50.5 8 8 0 0 0-4.8 7.33V206.68a8 8 0 0 0 4.8 7.331 32 32 0 0 1 11.2 50.494zM96 280v-72a8 8 0 0 0-2.343-5.657L83.313 192l10.344-10.343A8 8 0 0 0 96 176v-24a8 8 0 0 0-8-8H64V83.313l13.657-13.656A8 8 0 0 0 80 64V24a8 8 0 0 0-8-8H40a8 8 0 0 0-8 8v40a8 8 0 0 0 2.343 5.657L48 83.313V144H24a8 8 0 0 0-8 8v24a8 8 0 0 0 2.343 5.657L28.687 192l-10.344 10.343A8 8 0 0 0 16 208v72a8 8 0 0 0 8 8h64a8 8 0 0 0 8-8zM48 32h16v28.687l-8 8-8-8zm32 140.687-13.657 13.656a8 8 0 0 0 0 11.314L80 211.313V272H32v-60.687l13.657-13.656a8 8 0 0 0 0-11.314L32 172.687V160h48z" fill="#12245c" opacity="1" data-original="#12245c" class=""></path></g></g></svg>
                       </div>
                 <div class="content m-0">
                       <h6 class="mb-0">Staff</h6>
                       <h2>{{$ninjas}}</h2>
                 </div>
             </div>
             <div id="" class="graph-card">
                <canvas id="QuotLin" width="220" height="100"></canvas>
             </div>
             
          </a>
          <!-- End Icon Cart -->
       </li>
       <li>
          <a href="{{ url('admin/category') }}" class="icon-card height-100 align-items-center" style="height:100%; display: flex; align-items: center; justify-content: space-between; gap: 20px;">
              <div style="height:100%; display: flex;  align-items: center; gap: 20px; flex: 1 1;">
             <div class="icon purple m-0">
                  <!--<svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" x="0" y="0" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><g fill-rule="evenodd"><path d="M264.111 71.169h79.978a16.989 16.989 0 0 1 16.954 16.954v146.011a102.73 102.73 0 0 1 15.292 113.2l13.584 13.585a13.351 13.351 0 0 1 1.889 16.474l19.965 18.226.015-.015a5.5 5.5 0 0 1 7.772 0l51.49 51.496a23.4 23.4 0 0 1 6.878 14.368 18.048 18.048 0 0 1-5.036 14.552l-14.87 14.869a18.044 18.044 0 0 1-14.552 5.037 23.405 23.405 0 0 1-14.368-6.878l-51.49-51.491a5.5 5.5 0 0 1 0-7.771l.015-.016-16.584-18.17v66.01a16.989 16.989 0 0 1-16.954 16.954H50.948a16.989 16.989 0 0 1-16.954-16.954V88.123a16.989 16.989 0 0 1 16.954-16.954h79.977V60.158a14.34 14.34 0 0 1 4.8-10.61 16.152 16.152 0 0 1 10.887-4.195h14.734a32.139 32.139 0 0 1 10.428-19.8 37.674 37.674 0 0 1 50.137 0 32.144 32.144 0 0 1 10.428 19.8h16.094a16.149 16.149 0 0 1 10.886 4.2 14.34 14.34 0 0 1 4.8 10.61z" fill="#000000" opacity="1" data-original="#000000" class=""></path><path fill="#f7f7f8" d="M323.365 207.243v-102.03h-62.3a15.471 15.471 0 0 1-1.751 1.89 16.15 16.15 0 0 1-10.886 4.194H146.607a16.146 16.146 0 0 1-10.886-4.194 15.4 15.4 0 0 1-1.752-1.89h-62.3v295.641l51.149.568a5.474 5.474 0 0 1 5.432 5.474h.021v47.43h195.094v-57.3A102.678 102.678 0 0 1 199.691 243.76h-15.5a5.5 5.5 0 0 1 0-10.992h24.285q1.508-1.643 3.081-3.219a102.757 102.757 0 0 1 111.81-22.306zm-221.592 95.822h49.982a5.5 5.5 0 0 1 5.5 5.5v49.983a5.5 5.5 0 0 1-5.5 5.5h-49.982a5.5 5.5 0 0 1-5.5-5.5v-49.987a5.5 5.5 0 0 1 5.5-5.5zm0-81.562h49.982a5.5 5.5 0 0 1 5.5 5.5v49.982a5.5 5.5 0 0 1-5.5 5.5h-49.982a5.5 5.5 0 0 1-5.5-5.5V227a5.5 5.5 0 0 1 5.5-5.5zm0-81.562h49.982a5.5 5.5 0 0 1 5.5 5.5v49.979a5.5 5.5 0 0 1-5.5 5.5h-49.982a5.5 5.5 0 0 1-5.5-5.5v-49.982a5.5 5.5 0 0 1 5.5-5.5zm82.416 21.659a5.5 5.5 0 0 1 0-10.993h98.295a5.5 5.5 0 1 1 0 10.993zm0 25.707a5.5 5.5 0 0 1 0-10.993h98.295a5.5 5.5 0 1 1 0 10.993z" opacity="1" data-original="#f7f7f8" class=""></path><path fill="#c0dbfa" d="M350.05 223.433V88.123a5.994 5.994 0 0 0-5.961-5.962H264.11V94.22h59.58a10.55 10.55 0 0 1 7.581 3.238 10.873 10.873 0 0 1 3.086 7.58v107.544a102.89 102.89 0 0 1 15.693 10.851zM339.289 388.734l11.411 11.407a2.355 2.355 0 0 0 3.307 0L382.147 372a2.357 2.357 0 0 0 0-3.307l-11.407-11.41a103.143 103.143 0 0 1-31.451 31.451zM348.958 237.321a91.664 91.664 0 1 0 26.847 64.815 91.373 91.373 0 0 0-26.847-64.815zm-64.816-8.454a73.271 73.271 0 1 1-51.808 21.461 73.044 73.044 0 0 1 51.808-21.461z" opacity="1" data-original="#c0dbfa" class=""></path><path fill="#f7f7f8" d="M328.179 258.1a62.278 62.278 0 1 0 18.24 44.036 62.084 62.084 0 0 0-18.24-44.036z" opacity="1" data-original="#f7f7f8" class=""></path><g fill="#c0dbfa"><path d="M112.868 173.918a5.48 5.48 0 1 1 7.729-7.772l2.665 2.655 10.034-8.354a5.473 5.473 0 1 1 7 8.416l-13.654 11.368a5.481 5.481 0 0 1-7.579-.143l-6.194-6.17zm0 81.562a5.48 5.48 0 1 1 7.729-7.772l2.665 2.655 10.034-8.354a5.473 5.473 0 1 1 7 8.416l-13.654 11.368a5.481 5.481 0 0 1-7.579-.143l-6.194-6.17zm0 81.561a5.48 5.48 0 1 1 7.729-7.771l2.665 2.655 10.034-8.354a5.473 5.473 0 1 1 7 8.416l-13.654 11.368a5.481 5.481 0 0 1-7.579-.143l-6.194-6.171zm33.391-22.983h-38.99v38.99h38.99zm0-81.562h-38.99v38.99h38.99V232.5zm0-81.562h-38.99v38.99h38.99z" fill="#c0dbfa" opacity="1" data-original="#c0dbfa" class=""></path><path d="M334.357 399.345V454.5a10.872 10.872 0 0 1-3.086 7.58 10.546 10.546 0 0 1-7.581 3.238H122.777a5.481 5.481 0 0 1-4.058-1.79L62.4 410.1a5.466 5.466 0 0 1-1.7-3.972h-.014v-301.09a10.872 10.872 0 0 1 3.086-7.58 10.555 10.555 0 0 1 7.581-3.238h59.579V82.161H50.947a5.994 5.994 0 0 0-5.961 5.962v389.486a5.992 5.992 0 0 0 5.961 5.962h293.142a5.992 5.992 0 0 0 5.961-5.962v-66a13.26 13.26 0 0 1-7.125-3.7zM367.399 402.289l17.994 19.71 18.613-18.612-19.711-17.994zM415.673 407.263l-26.4 26.4 47.6 47.605a12.358 12.358 0 0 0 7.541 3.7 7.225 7.225 0 0 0 5.836-1.859l14.87-14.869a7.224 7.224 0 0 0 1.858-5.836 12.358 12.358 0 0 0-3.7-7.541z" fill="#c0dbfa" opacity="1" data-original="#c0dbfa" class=""></path><path d="m80.226 411.899 37.055 35.153v-34.741zM166.668 56.346h-20.061a5.164 5.164 0 0 0-3.5 1.274 3.461 3.461 0 0 0-1.189 2.537v36.336a3.463 3.463 0 0 0 1.189 2.538 5.169 5.169 0 0 0 3.5 1.274h101.822a5.163 5.163 0 0 0 3.5-1.274 3.463 3.463 0 0 0 1.189-2.538V60.157a3.461 3.461 0 0 0-1.189-2.537 5.163 5.163 0 0 0-3.5-1.274h-21.422v-.01c-.121 0-.242 0-.365-.012a5.486 5.486 0 0 1-5.109-5.84l.044-.689v-.674a20.968 20.968 0 0 0-7.051-15.5 26.893 26.893 0 0 0-35.366 0 20.968 20.968 0 0 0-7.051 15.5c0 .564-.009.571-.006.674l.023.36a5.5 5.5 0 0 1-5.453 6.191z" fill="#c0dbfa" opacity="1" data-original="#c0dbfa" class=""></path></g></g></g></svg>-->
                <img src="{{ asset('') }}admin-assets/assets/img/car-service.png" class="img-fluid">
             </div>
             <div class="content m-0">
                   <h6 class="mb-0">Services</h6>
                   <h2>{{$services}}</h2>
             </div>
             </div>
             
             <div id="" class="graph-card">
                <canvas id="RequesLin" width="220" height="100"></canvas>
             </div>
          </a>
          <!-- End Icon Cart -->
       </li>
      
   
      
     
       <li>
           <!--flex-direction: column; justify-content: center;-->
          <a href="{{ url('admin/recoverybookings') }}" class="icon-card height-100 align-items-center" style="height:100%; display: flex;  align-items: center; justify-content: space-between; gap: 20px;">
              <div style="height:100%; display: flex;  align-items: center; gap: 20px; flex: 1 1;">
                 <div class="icon purple m-0">
                       <!--<i class="bx bx-user"></i>-->
                       <img src="{{ asset('') }}admin-assets/assets/img/products.png" class="img-fluid">
                 </div>
                 <div class="content m-0">
                       <h6 class="mb-0">Products</h6>
                       <h2>{{$products}}</h2>
                 </div>
             </div>
             <div id="" class="graph-card">
                <canvas id="CustomerLin" width="220" height="100"></canvas>
             </div>
             
          </a>
          <!-- End Icon Cart -->
       </li>
       <li>
           <!--flex-direction: column; justify-content: center;-->
          <a href="{{ url('admin/orders') }}" class="icon-card height-100 align-items-center" style="height:100%; display: flex;  align-items: center; justify-content: space-between; gap: 20px;">
              <div style="height:100%; display: flex;  align-items: center; gap: 20px; flex: 1 1;">
                 <div class="icon purple m-0">
                       <!--<i class="bx bx-user"></i>-->
                       <img src="{{ asset('') }}admin-assets/assets/img/orders.png" class="img-fluid">
                 </div>
                 <div class="content m-0">
                       <h6 class="mb-0">Orders</h6>
                       <h2>{{$orders}}</h2>
                 </div>
             </div>
             <div id="" class="graph-card">
                <canvas id="CustomerLin" width="220" height="100"></canvas>
             </div>
             
          </a>
          <!-- End Icon Cart -->
       </li>
       
       
   
   </ul>

<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card h-100 mb-0">
          <h5 class="card-header">
            Booking By Service
          </h5>
          <div class="card-body">
           <canvas id="pieChartnew"></canvas>
          </div>
        </div>
    </div>
    
    <div class="col-lg-6 mb-4">
        <div class="card h-100 mb-0">
          <h5 class="card-header">
            Order By Products
          </h5>
          <div class="card-body">
           <canvas id="productsChart"></canvas>
          </div>
        </div>
    </div>
    
    <div class="col-lg-6 mb-4">
        <div class="card h-100 mb-0">
          <h5 class="card-header">
            Booking Per Day
          </h5>
          <div class="card-body">
           <canvas id="bookingdaily" class="custom-card"></canvas>
          </div>
        </div>
    </div>
    
    <div class="col-lg-6 mb-4">
        <div class="card h-100 mb-0">
          <h5 class="card-header">
            Revenue Per Month
          </h5>
          <div class="card-body">
           <canvas id="revenuemonthly" class="custom-card"></canvas>
          </div>
        </div>
    </div>
    <div class="col-12 mb-4">
        <div class="card">
          <h5 class="card-header">
            Latest Registrations
          </h5>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered">
                <thead>
                    <tr class="table-info">
                        <th>#</th>
                        <th>Profile Image</th>
                        <th>Customer ID</th>
                        <th>Full Name</th>
                        <th>Contact Number</th>
                        <th>Email ID</th>
                        <th>Created Date</th>
                        <th>Status</th>
                
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i=0; ?>
                    @foreach($all_customers as $datarow) 
                        <?php $i++ ?>
                        <tr>
                            <td>{{$i}}</td>
                            <td> <div class="d-flex align-items-center">
                                    <span>
                                        @if(!empty($datarow->user_image))
                                        <img src="{{asset($datarow->user_image)}}" style="width:60px;height:60px;object-fit:cover;" class="rounded-circle" alt="User">
                                        @endif
                                    </span>
                                   
                                </div></td>
                            <td>
                                <?php echo config('global.sale_order_prefix').date(date('Ymd', strtotime($datarow->created_at))).$datarow->id; ?>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                  
                                    <span class="ml-3">
                                        <a href="#" class="yellow-color">{{$datarow->name}}</a>
                                        
                                    </span>
                                </div>
                            </td>
                             <td>
                                <div class="d-flex align-items-center">
                                   
                                    <span class="ml-3">
                                        
                                        <div>{{'+'.str_replace("+","",$datarow->dial_code.' '.$datarow->phone)}}</div>
                                    </span>
                                </div>
                            </td>
                            
                            <td>
                                <div class="d-flex align-items-center">
                                    
                                    <span class="ml-3">
                                        
                                        <div>{{$datarow->email}}</div>
                                        
                                    </span>
                                </div>
                            </td>
                            
                            <td>{{web_date_in_timezone($datarow->created_at,'d-M-Y h:i A')}}</td>
                        
                            <td>
                                <label class="switch s-icons s-outline  s-outline-warning mb-2 mt-2 mr-2">
                                            <input type="checkbox" class="change_status" data-id="{{ $datarow->id }}"
                                                data-url="{{ url('admin/customers/change_status') }}"
                                                @if ($datarow->active) checked @endif>
                                            <span class="slider round"></span>
                                </label>
                            </td>
                           
                            <td class="text-center">
                                <div class="dropdown custom-dropdown">
                                    <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink7" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                        <i class="flaticon-dot-three"></i>
                                    </a>
    
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuLink7">
                                         @if(check_permission('customers','Edit'))
                                        <a class="dropdown-item" href="{{url('admin/customers/'.$datarow->id.'/edit')}}?view=1"><i class="flaticon-plus"></i> View</a>
                                        @endif
                                        @if(request('show_report')!=1)
                                        @if(check_permission('customers','Edit'))
                                        <a class="dropdown-item" href="{{url('admin/customers/'.$datarow->id.'/edit')}}"><i class="flaticon-pencil-1"></i> Edit</a>
                                        @endif 
                                        
                                        @if(check_permission('customers','Edit'))
                                        <a class="dropdown-item" href="{{url('admin/orders?customer='.$datarow->id.'&view_customer=1')}}"><i class="flaticon-pencil-1"></i>Orders ({{$datarow->orders_count}})</a>
                                        @endif
                                        @if(check_permission('customers','Edit'))
                                        <a class="dropdown-item" href="{{url('admin/customer/member_ships?user_id='.$datarow->id)}}"><i class="flaticon-pencil-1"></i>Subscriptions </a>
                                        @endif
                                        
                                        
                                        
                                        
                                       {{-- @if(check_permission('customers','ChangePassword'))
                                        <a class="dropdown-item" userid="{{$datarow->id}}" data-role="change_password" ><i class="flaticon-plus"></i> Change Password</a>
                                        @endif --}}
                                       
                                        @if(check_permission('customers','Delete'))
                                        <a class="dropdown-item" data-role="unlink"
                                        data-message="Do you want to remove this Customer?"
                                        href="{{ url('admin/customers/' . $datarow->id) }}"><i
                                            class="flaticon-delete-1"></i> Delete</a>
                                        @endif
    
                                        <a class="dropdown-item" href="{{url('admin/vehicle?customer='.$datarow->id)}}"><i class="flaticon-view"></i> My Vehicles</a>
                                      
                                        @endif
                                        
                                    </div>
                                </div>
                            </td>
                            
                            
                        </tr>
                    @endforeach
                </tbody>

              </table>
            </div>
          </div>
        </div>
    </div>
</div>

       

 

<div class="row" style="display:none;">
   <div class="col-xl-5 col-lg-6 mb-4 custom-pr">
      <div class="card h-100">
         <div class="card-body p-2">
            <canvas id="piechart" width="600" height="400"></canvas>
         </div>
      </div>
   </div>
   <div class="col-xl-7 col-lg-6 mb-4 custom-pl">
      <div class="card h-100">
         <div class="card-body p-2">
            <canvas id="chart" width="600" height="400"></canvas>
         </div>
      </div>
   </div>
</div>
{{-- <div class="row d-none">
   <div class="col-lg-12 mb-4">
      
      <div class="tab-content mt-5" id="pills-tabContent">
         <div class="tab-pane fade" id="pills-vendors" role="tabpanel" aria-labelledby="pills-vendors-tab">
            <div class="card custom-card">
               <div class="row align-items-center">
                  <div class="col-lg-6">
                     <div class="">
                        <div class="mb-2">
                           <h6 class="text-xl">Lorem Ipsum</h6>
                           <p class="text-xxs mb-0">Lorem Ipsum is simply dummy text of the printing and
                              typesetting industry.
                           </p>
                        </div>
                        <div class="mb-0">
                           <h6 class="text-xl">Lorem Ipsum</h6>
                           <p class="text-xxs mb-0">Lorem Ipsum is simply dummy text of the printing and
                              typesetting industry.
                           </p>
                        </div>
                     </div>
                  </div>
                  <div class="col-lg-6">
                     <div class="progress-circle">
                        <div role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"
                           style="--value: 75"></div>
                        <div role="progressbar" aria-valuenow="71" aria-valuemin="0" aria-valuemax="100"
                           style="--value: 71"></div>
                        <div role="progressbar" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                           style="--value: 30"></div>
                        <div role="progressbar" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100"
                           style="--value: 45"></div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="tab-pane fade" id="pills-product" role="tabpanel" aria-labelledby="pills-product-tab">
            <div class="card custom-card">
               <div class="row align-items-center">
                  <div class="col-lg-6">
                     <div class="">
                        <div class="mb-2">
                           <h6 class="text-xl">Lorem Ipsum</h6>
                           <p class="text-xxs mb-0">Lorem Ipsum is simply dummy text of the printing and
                              typesetting industry.
                           </p>
                        </div>
                        <div class="mb-0">
                           <h6 class="text-xl">Lorem Ipsum</h6>
                           <p class="text-xxs mb-0">Lorem Ipsum is simply dummy text of the printing and
                              typesetting industry.
                           </p>
                        </div>
                     </div>
                  </div>
                  <div class="col-lg-6">
                     <div class="progress-circle">
                        <div role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"
                           style="--value: 75"></div>
                        <div role="progressbar" aria-valuenow="71" aria-valuemin="0" aria-valuemax="100"
                           style="--value: 71"></div>
                        <div role="progressbar" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                           style="--value: 30"></div>
                        <div role="progressbar" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100"
                           style="--value: 45"></div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="tab-pane fade" id="pills-stores" role="tabpanel" aria-labelledby="pills-stores-tab">
            <div class="card custom-card">
               <div class="row align-items-center">
                  <div class="col-lg-6">
                     <div class="">
                        <div class="mb-2">
                           <h6 class="text-xl">Lorem Ipsum</h6>
                           <p class="text-xxs mb-0">Lorem Ipsum is simply dummy text of the printing and
                              typesetting industry.
                           </p>
                        </div>
                        <div class="mb-0">
                           <h6 class="text-xl">Lorem Ipsum</h6>
                           <p class="text-xxs mb-0">Lorem Ipsum is simply dummy text of the printing and
                              typesetting industry.
                           </p>
                        </div>
                     </div>
                  </div>
                  <div class="col-lg-6">
                     <div class="progress-circle">
                        <div role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"
                           style="--value: 75"></div>
                        <div role="progressbar" aria-valuenow="71" aria-valuemin="0" aria-valuemax="100"
                           style="--value: 71"></div>
                        <div role="progressbar" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"
                           style="--value: 30"></div>
                        <div role="progressbar" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100"
                           style="--value: 45"></div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div> --}}
<div class="row  mb-4">
   <div class="col-12" style="display:none;">
      <div class="card custom-card">
         <div class="card-header "> <b style="color: black;">Latest Orders</b></div>
         <table class="table table-responsive recent-orders-table mb-0"
            style="max-height: 330px; overflow-y: scroll;">
            <thead>
               <tr>
                  <th scope="col" width="10%">Order ID</th>
                  <th scope="col" width="25%">Customer</th>
                  <th scope="col" width="25%">Order Date</th>
                  <th scope="col" width="15%">Total</th>
                  <th scope="col" width="15%">Status</th>
                  <th scope="col" width="10%">View</th>
               </tr>
            </thead>
            <tbody>
               @if($latest_orders->isEmpty())
               <tr>
                  <td colspan="6"> No Data</td>
               </tr>
               @endif
               @foreach ($latest_orders as $item)
               <tr>
                  <td><?php echo config('global.sale_order_prefix') . date(date('Ymd', strtotime($item->created_at))) . $item->order_id; ?></td>
                  <td>{{ $item->name ?? $item->customer_name }}</td>
                  <td>{{ web_date_in_timezone($item->booking_date, 'M d h:i A') }}</td>
                  <td><img src="{{ asset('') }}front_end/image/UAE_Dirham_Symbol.png" width="60" class="img-fluid" alt="AED" /> {{ $item->grand_total }}</td>
                  <td><span class="badge badge-info"> {{ $item->status_text }}</span></td>
                  <td><a href="{{ url('admin/order_details/' . $item->order_id) }}"><span
                     class="badge badge-success"> Details</span></a></td>
               </tr>
               @endforeach
            </tbody>
         </table>
      </div>
   </div>
   {{--<div class="col-6">
      <div class="card custom-card">
         <div class="card-header "> <b style="color: black;">Items Are Ready For Delivery</b></div>
         <table class="table table-responsive recent-orders-table mb-0"
            style="max-height: 330px; overflow-y: scroll;">
            <thead>
               <tr>
                  <th scope="col" width="10%">Order ID</th>
                  <th scope="col" width="40%">Product</th>
                  <th scope="col" width="25%">Order Date</th>
                  <th scope="col" width="15%">Total</th>
                  <th scope="col" width="10%">View</th>
               </tr>
            </thead>
            <tbody>
               @if($ready_for_delivery->isEmpty())
               <tr>
                  <td colspan="6"> No Data</td>
               </tr>
               @endif
               @foreach ($ready_for_delivery as $item)
               <tr>
                  <td><?php echo config('global.sale_order_prefix') . date(date('Ymd', strtotime($item->created_at))) . $item->order_id; ?></td>
                  <td>{{ $item->product_name }}</td>
                  <td>{{ web_date_in_timezone($item->booking_date, 'M d h:i A') }}</td>
                  <td>GBP {{ $item->total }}</td>
                  <td><a href="{{ url('admin/order_details/' . $item->order_id) }}"><span
                     class="badge badge-success"> Details</span></a></td>
               </tr>
               @endforeach
            </tbody>
         </table>
      </div>
   </div>
</div> --}}
{{-- <div class="row mb-4">
   <div class="col-lg-12">
      <div class="row">
         <div class="col-12">
            <div class="row">
               <div class="col-lg-6">
                  <div class="card custom-card">
                     <b style="color: black;">Order Product Statistics</b>
                     <div class="chart" style="position: relative; height: 35vh; overflow: hidden;">
                           @if(count($st_count) > 0)
                              <canvas id="orderschart"></canvas>
                           @else    
                              <div id="no-data">Nothing to display</div>
                           @endif
                     </div>
                  </div>
               </div>
              
            </div>
            <div class="row mt-4 d-none">
               <div class="col-lg-12">
                  <div class="card custom-card">
                     <div class="col-lg-12">
                        <b style="color: black;">Vendor Registration</b>
                        <ul class="nav justify-content-sm-end justify-content-center monthly-chart-tab nav-pills"
                           id="monthly-chart" role="tablist">
                           <li class="nav-item">
                              <a class="nav-link active" id="monthly-chart-weekly-tab" data-toggle="pill"
                                 href="#monthly-chart-weekly" role="tab"
                                 aria-controls="monthly-chart-weekly" aria-selected="true">Last 7 Days</a>
                           </li>
                           <li class="nav-item">
                              <a class="nav-link" id="monthly-chart-monthly-tab" data-toggle="pill"
                                 href="#monthly-chart-monthly" role="tab"
                                 aria-controls="monthly-chart-monthly" aria-selected="true">Monthly</a>
                           </li>
                           <li class="nav-item">
                              <a class="nav-link" id="monthly-chart-yearly-tab" data-toggle="pill"
                                 href="#monthly-chart-yearly" role="tab"
                                 aria-controls="monthly-chart-yearly" aria-selected="false">Yearly</a>
                           </li>
                        </ul>
                     </div>
                     <div class="tab-content" id="monthly-chartContent">
                        <div class="tab-pane fade show active" id="monthly-chart-weekly" role="tabpanel"
                           aria-labelledby="monthly-chart-weekly-tab">
                           <div class="v-pv-weekly" style="height: 300px; width: 100%; margin-top: 30px;">
                           </div>
                        </div>
                        <div class="tab-pane fade" id="monthly-chart-monthly" role="tabpanel"
                           aria-labelledby="monthly-chart-monthly-tab">
                           <div class="v-pv-monthly" style="height: 300px; width: 100%; margin-top: 30px;">
                           </div>
                        
                        </div>
                        <div class="tab-pane fade" id="monthly-chart-yearly" role="tabpanel"
                           aria-labelledby="monthly-chart-yearly-tab">
                           <div class="v-pv-yearly" style="height: 300px; width: 100%; margin-top: 30px;">
                           </div>
                          
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            
         </div>
      </div>
   </div>
</div> --}}
</div>
@stop
@section('footer')
<script src="{{asset('')}}admin-assets/plugins/charts/chartist/chartist.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"
   integrity="sha512-ElRFoEQdI5Ht6kZvyzXhYG9NqjtkmlkfYk0wr6wHxU9JEHakS7UJZNeml5ALk+8IKlU6jDgMabC3vkumRokgJA=="
   crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0-rc"></script>

<script src="https://developers.google.com/maps/documentation/javascript/examples/markerclusterer/markerclusterer.js"></script>
<script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=AIzaSyB8QkOt74HuPCD8N6m1OfwSzyb0NWnjorg&v=weekly&libraries=visualization"></script>

@stop
@section('script')
<script>
   var orderschartctx = document.getElementById("orderschart");
   var myChart = new Chart(orderschartctx, {
       type: 'doughnut',
       data: {
           labels: ['Pending', 'Accepted', 'Ready For Delivery', 'Dispatched', 'Delivered', 'Cancelled',
               'Return Pending', 'Returned', 'Return Rejected'
           ],
           datasets: [{
               label: '',
               data: [{{ $st_count['pending_count'] }}, {{ $st_count['accepted_count'] }},
                   {{ $st_count['ready_for_delivery_count'] }},
                   {{ $st_count['dispatched_count'] }}, {{ $st_count['delivered_count'] }},
                   {{ $st_count['cancelled_count'] }}, {{ $st_count['return_pending_count'] }},
                   {{ $st_count['returned_count'] }}, {{ $st_count['return_rejected_count'] }}
               ],
               backgroundColor: [
                   'rgba(202, 153, 67, 0.8)',
                   'rgba(0, 0, 0, 0.8)',
                   'rgba(235, 192, 94, 0.8)',
                   'rgba(73, 0, 0, 0.8)',
                   'rgba(156, 210, 57, 0.8)',
                   'rgba(99, 68, 94, 0.8)',
                   'rgba(189, 100, 24, 0.8)',
                   'rgba(45, 28, 85, 0.8)',
                   'rgba(55, 222, 1, 0.8)',
               ],
               borderColor: [
                   'rgba(202, 153, 67, 0.8)',
                   'rgba(0, 0, 0, 0.8)',
                   'rgba(235, 192, 94, 0.8)',
                   'rgba(73, 0, 0, 0.8)',
                   'rgba(156, 210, 57, 0.8)',
                   'rgba(99, 68, 94, 0.8)',
                   'rgba(189, 100, 24, 0.8)',
                   'rgba(45, 28, 85, 0.8)',
                   'rgba(55, 222, 1, 0.8)',
               ],
               borderWidth: 2
           }]
       },
       options: {
           cutout: 60,
           centerPercentage: 80,
           responsive: true,
           maintainAspectRatio: false,
           tooltips: {
               enabled: true
           },
           interaction: {
               intersect: false
           },
           plugins: {
               legend: {
                   display: true,
                   position: 'bottom',
   
                   labels: {
                       font: {
                           size: 10
                       },
                       boxWidth: 10
                   }
               }
           },
       }
   });

   var serviceCanvas = document.getElementById("piechart");

   var serviceData = {
      labels: [
         "Customers",
         "Vendors",
         "Inventory",
         "Orders",
      ],
      datasets: [
         {
               data: [133.3, 86.2, 52.2, 51.2],
               backgroundColor: [
                  "#9b51e0",
                  "#219653",
                  "#f2994a",
                  "#4a6cf7"
               ]
         }],
         options: {
            legend: {
                  position: 'top',
                  display: true
              },
              scale: {
                    display: true,
                    ticks: {
                          beginAtZero: true,
                            }
                     },
              responsive:true,
              maintainAspectRatio: true,
         }
   };

   var pieChart = new Chart(serviceCanvas, {
   type: 'pie',
   data: serviceData
   });

   var ctx = document.getElementById("chart").getContext('2d');
        var barChart = new Chart(ctx, {
          type: 'bar',
          data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
              label: 'Customers',
              data: [12, 19, 3, 17, 28, 24, 7, 15, 9, 6, 12, 7],
              backgroundColor: "rgba(242, 153, 74, 0.1)",
              borderColor: "#f2994a",
              hoverBackgroundColor: "rgba(242, 153, 74, 0.4)",
              hoverBorderColor: "rgba(242, 153, 74, 1)",
              borderWidth: 2,
              fill: true,
              borderRadius: 2,
              datalabels: {
                            display: false
                        }
            }, {
              label: 'Inventory',
              data: [30, 29, 5, 5, 20, 3, 10, 15, 9, 6, 12, 7],
              backgroundColor: "rgba(33, 150, 83, 0.1)",
              borderColor: "#219653",
              hoverBackgroundColor: "rgba(33, 150, 83, 0.4)",
              hoverBorderColor: "rgba(33, 150, 83, 1)",
              borderWidth: 2,
              fill: true,
              borderRadius: 2,
              datalabels: {
                            display: false
                        }
            }, {
              label: 'Orders',
              data: [30, 29, 5, 5, 20, 3, 10, 15, 9, 6, 12, 7],
              backgroundColor: "rgba(155, 81, 224, 0.1)",
              borderColor: "#9b51e0",
              hoverBackgroundColor: "rgba(155, 81, 224, 0.4)",
              hoverBorderColor: "rgba(155, 81, 224, 1)",
              borderWidth: 2,
              fill: true,
              borderRadius: 2,
              datalabels: {
                            display: false
                        }
            }]
          },
          options: {
              scales: {
                 y: {
                    grid: {
                       display: false
                    }
                 },
                 x: {
                    grid: {
                       display: false
                    }
                 }
              }
        	}
        });

   
//   chartInspection
   var ctx = document.getElementById("chartInspection").getContext('2d');
        var barChart = new Chart(ctx, {
          type: 'bar',
          data: {
            labels: ['Jan', 'Feb', 'Mar'],
            datasets: [{
              label: 'Pending',
              data: [12, 19, 3, 17, 28, 24, 7, 15, 9, 6, 12, 7],
              backgroundColor: "rgba(251, 198, 75, 0.9)",
            //   borderColor: "#f2994a",
              hoverBackgroundColor: "rgba(251, 198, 75, 0.6)",
            //   hoverBorderColor: "rgba(242, 153, 74, 1)",
            //   borderWidth: 2,
              fill: true,
              borderRadius: 2,
              datalabels: {
                            display: false
                        }
            }, {
              label: 'Accpeted',
              data: [30, 25, 5, 5, 20, 3, 10, 15, 9, 6, 12, 7],
              backgroundColor: "rgba(98, 207, 151, 0.9)",
            //   borderColor: "#219653",
              hoverBackgroundColor: "rgba(98, 207, 151, 0.6)",
            //   hoverBorderColor: "rgba(33, 150, 83, 1)",
            //   borderWidth: 2,
              fill: true,
              borderRadius: 2,
              datalabels: {
                            display: false
                        }
            }, {
              label: 'Under process',
              data: [30, 25, 5, 5, 20, 3, 10, 15, 9, 6, 12, 7],
              backgroundColor: "rgba(74, 165, 255, 0.9)",
            //   borderColor: "#9b51e0",
              hoverBackgroundColor: "rgba(74, 165, 255, 0.6)",
            //   hoverBorderColor: "rgba(155, 81, 224, 1)",
            //   borderWidth: 2,
              fill: true,
              borderRadius: 2,
              datalabels: {
                            display: false
                        }
            },{
              label: 'completed',
              data: [30, 25, 5, 5, 20, 3, 10, 15, 9, 6, 12, 7],
              backgroundColor: "rgba(9, 197, 100, 0.9)",
            //   borderColor: "#219653",
              hoverBackgroundColor: "rgba(9, 197, 100, 0.6)",
            //   hoverBorderColor: "rgba(33, 150, 83, 1)",
            //   borderWidth: 2,
              fill: true,
              borderRadius: 2,
              datalabels: {
                            display: false
                        }
            }]
          },
          options: {
              scales: {
                 y: {
                    grid: {
                       display: false
                    }
                 },
                 x: {
                    grid: {
                       display: false
                    }
                 }
              }
        	}
        });
        
        
        //   chartQuatations
   var ctx = document.getElementById("chartQuatations").getContext('2d');
        var barChart = new Chart(ctx, {
          type: 'bar',
          data: {
            labels: ['Jan', 'Feb', 'Mar'],
            datasets: [{
              label: 'Pending',
              data: [12, 19, 3, 17, 28, 24, 7, 15, 9, 6, 12, 7],
              backgroundColor: "rgba(251, 198, 75, 0.9)",
            //   borderColor: "#f2994a",
              hoverBackgroundColor: "rgba(251, 198, 75, 0.6)",
            //   hoverBorderColor: "rgba(242, 153, 74, 1)",
            //   borderWidth: 2,
              fill: true,
              borderRadius: 2,
              datalabels: {
                            display: false
                        }
            }, {
              label: 'Accpeted',
              data: [30, 25, 5, 5, 20, 3, 10, 15, 9, 6, 12, 7],
              backgroundColor: "rgba(98, 207, 151, 0.9)",
            //   borderColor: "#219653",
              hoverBackgroundColor: "rgba(98, 207, 151, 0.6)",
            //   hoverBorderColor: "rgba(33, 150, 83, 1)",
            //   borderWidth: 2,
              fill: true,
              borderRadius: 2,
              datalabels: {
                            display: false
                        }
            }, {
              label: 'Under process',
              data: [30, 25, 5, 5, 20, 3, 10, 15, 9, 6, 12, 7],
              backgroundColor: "rgba(74, 165, 255, 0.9)",
            //   borderColor: "#9b51e0",
              hoverBackgroundColor: "rgba(74, 165, 255, 0.6)",
            //   hoverBorderColor: "rgba(155, 81, 224, 1)",
            //   borderWidth: 2,
              fill: true,
              borderRadius: 2,
              datalabels: {
                            display: false
                        }
            },{
              label: 'completed',
              data: [30, 25, 5, 5, 20, 3, 10, 15, 9, 6, 12, 7],
              backgroundColor: "rgba(9, 197, 100, 0.9)",
            //   borderColor: "#219653",
              hoverBackgroundColor: "rgba(9, 197, 100, 0.6)",
            //   hoverBorderColor: "rgba(33, 150, 83, 1)",
            //   borderWidth: 2,
              fill: true,
              borderRadius: 2,
              datalabels: {
                            display: false
                        }
            }]
          },
          options: {
              scales: {
                 y: {
                    grid: {
                       display: false
                    }
                 },
                 x: {
                    grid: {
                       display: false
                    }
                 }
              }
        	}
        });
        
        
    const ctxLIn = document.getElementById('CustomerLin').getContext('2d');
    const CustomerLin = new Chart(ctxLIn, {
        type: 'line',
        data: {
            labels: ['January', 'February', 'March', 'April'],
            datasets: [{
                // label: 'Number of Items Sold',
                data: [0, 19, 3, 5],
                backgroundColor: 'rgba(155, 81, 204, 0.2)',
                borderColor: 'rgba(155, 81, 204, 1)',
                borderWidth: 1,
                tension: 0.4 // Adjust this value for more or less curvature
            }]
        },
        options: {
            scales: {
                x: {
                    display: false, // Completely hides the x-axis
                },
                y: {
                    display: false, // Completely hides the y-axis
                }
            },
            plugins: {
                legend: {
                    display: false // Hides the legend
                }
            }
        }
    });
    
    
    const ctxLInT = document.getElementById('TechLin').getContext('2d');
    const TechLin = new Chart(ctxLInT, {
        type: 'line',
        data: {
            labels: ['January', 'February', 'March', 'April'],
            datasets: [{
                // label: 'Number of Items Sold',
                data: [0, 19, 3, 5],
                backgroundColor: 'rgba(33, 150, 83, 0.2)',
                borderColor: 'rgba(33, 150, 83, 1)',
                borderWidth: 1,
                tension: 0.4 // Adjust this value for more or less curvature
            }]
        },
        options: {
            scales: {
                x: {
                    display: false, // Completely hides the x-axis
                },
                y: {
                    display: false, // Completely hides the y-axis
                }
            },
            plugins: {
                legend: {
                    display: false // Hides the legend
                }
            }
        }
    });
    
    
    
    const ctxLInQ = document.getElementById('QuotLin').getContext('2d');
    const QuotLin = new Chart(ctxLInQ, {
        type: 'line',
        data: {
            labels: ['January', 'February', 'March', 'April'],
            datasets: [{
                // label: 'Number of Items Sold',
                data: [0, 19, 3, 5],
                backgroundColor: 'rgba(242, 153, 74, 0.2)',
                borderColor: 'rgba(242, 153, 74, 1)',
                borderWidth: 1,
                tension: 0.4 // Adjust this value for more or less curvature
            }]
        },
        options: {
            scales: {
                x: {
                    display: false, // Completely hides the x-axis
                },
                y: {
                    display: false, // Completely hides the y-axis
                }
            },
            plugins: {
                legend: {
                    display: false // Hides the legend
                }
            }
        }
    });
    
    
    const ctxLInR = document.getElementById('RequesLin').getContext('2d');
    const RequesLin = new Chart(ctxLInR, {
        type: 'line',
        data: {
            labels: ['January', 'February', 'March', 'April'],
            datasets: [{
                // label: 'Number of Items Sold',
                data: [0, 19, 3, 5],
                backgroundColor: 'rgba(0, 128, 255, 0.2)',
                borderColor: 'rgba(0, 128, 255, 1)',
                borderWidth: 1,
                tension: 0.4 // Adjust this value for more or less curvature
            }]
        },
        options: {
            scales: {
                x: {
                    display: false, // Completely hides the x-axis
                },
                y: {
                    display: false, // Completely hides the y-axis
                }
            },
            plugins: {
                legend: {
                    display: false // Hides the legend
                }
            }
        }
    });
   
//    var vendorschartctx = document.getElementById("vendorschart");
//    var myChart = new Chart(vendorschart, {
//        type: 'doughnut',
//        data: {
//            labels: ['Daily', 'Week', 'Ready For Delivery', 'Dispatched', 'Delivered', 'Cancelled',
//                'Return Pending', 'Returned', 'Return Rejected'
//            ],
//            datasets: [{
//                label: '',
//                data: [{{ $st_count['pending_count'] }}, {{ $st_count['accepted_count'] }},
//                    {{ $st_count['ready_for_delivery_count'] }},
//                    {{ $st_count['dispatched_count'] }}, {{ $st_count['delivered_count'] }},
//                    {{ $st_count['cancelled_count'] }}, {{ $st_count['return_pending_count'] }},
//                    {{ $st_count['returned_count'] }}, {{ $st_count['return_rejected_count'] }}
//                ],
//                backgroundColor: [
//                    'rgba(202, 153, 67, 0.8)',
//                    'rgba(0, 0, 0, 0.8)',
//                    'rgba(235, 192, 94, 0.8)',
//                    'rgba(73, 0, 0, 0.8)',
//                    'rgba(156, 210, 57, 0.8)',
//                    'rgba(99, 68, 94, 0.8)',
//                    'rgba(189, 100, 24, 0.8)',
//                    'rgba(45, 28, 85, 0.8)',
//                    'rgba(55, 222, 1, 0.8)',
//                ],
//                borderColor: [
//                    'rgba(202, 153, 67, 0.8)',
//                    'rgba(0, 0, 0, 0.8)',
//                    'rgba(235, 192, 94, 0.8)',
//                    'rgba(73, 0, 0, 0.8)',
//                    'rgba(156, 210, 57, 0.8)',
//                    'rgba(99, 68, 94, 0.8)',
//                    'rgba(189, 100, 24, 0.8)',
//                    'rgba(45, 28, 85, 0.8)',
//                    'rgba(55, 222, 1, 0.8)',
//                ],
//                borderWidth: 2
//            }]
//        },
//        options: {
//            cutout: 60,
//            centerPercentage: 80,
//            responsive: true,
//            maintainAspectRatio: false,
//            tooltips: {
//                enabled: true
//            },
//            interaction: {
//                intersect: false
//            },
//            plugins: {
//                legend: {
//                    display: true,
//                    position: 'bottom',
   
//                    labels: {
//                        font: {
//                            size: 10
//                        },
//                        boxWidth: 10
//                    }
//                }
//            },
//        }
//    });
</script>
<script>
   var data1 = {
       labels: <?php print_r(json_encode(array_values($last_7_days_name))) ?>,
       series: [
   
   
           <?php print_r(json_encode(array_values($weeklyVendr))) ?>,
       ]
   };
   
   var options = {
       seriesBarDistance: 10,
       axisY: {
           labelInterpolationFnc: function(value) {
               return value + '';
           },
           onlyInteger: true,
       }
   };
   
   var responsiveOptions = [
       ['screen and (max-width: 575px)', {
           seriesBarDistance: 5,
           axisX: {
               labelInterpolationFnc: function(value) {
                   return value[0];
               }
           }
       }]
   ];
   new Chartist.Bar('.v-pv-weekly', data1, options, responsiveOptions);
   $('.monthly-chart-tab li a').on('shown.bs.tab', function(event) {   
       var responsiveOptionsMonthly = [
           ['screen and (max-width: 575px)', {
               axisX: {
                   labelInterpolationFnc: function(value) {
                       return value[0];
                   }
               }
           }]
       ];
   
       new Chartist.Line('.v-pv-monthly', {
           labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov',
               'Dec'],
           series: [
               <?php print_r(json_encode(array_values($monthlyVendr))) ?>,
           ]
       }, {
           fullWidth: true,
           axisY: {
               onlyInteger: true,
               offset: 20,
               labelInterpolationFnc: function(value) {
                   return value + '';
               },
           }
       }, responsiveOptionsMonthly);
   
   
       var responsiveOptionsYearly = [
           ['screen and (max-width: 575px)', {
               axisX: {
                   labelInterpolationFnc: function(value) {
                       return value[2] + value[3];
                   }
               }
           }]
       ];
   
       new Chartist.Line('.v-pv-yearly', {
           labels: [2016, 2017, 2018, 2019, 2020, 2021, 2022],
           series: [
            <?php print_r(json_encode(array_values($yearlyVendr))) ?>,
           ]
       }, {
           low: 0,
           showArea: true,
           axisY: {
               onlyInteger: true,
               offset: 20,
               labelInterpolationFnc: function(value) {
                   return value + '';
               },
           }
       }, responsiveOptionsYearly);
   
   })
   
 
</script>

<script  type="module" defer>
$(document).ready(function() {
    var destinations = [
        {
            "ItemId": `87`,
            "Name": `Freelance Scuba Diver`,
            "Url": `https://sporologyapp.com/details/eyJpdiI6IllZT1haY0E4NmtVK2h5SVNyNUo4K2c9PSIsInZhbHVlIjoiUGpQaHZvZ1NuZ3B4VjhJdGtWdFZydz09IiwibWFjIjoiMTkwM2I2NDdhYzZjNzBiMTA1YjhkNThjMjc0NjNjY2NkMTYyOGU2NmNmZTE3OGIwMGM2MjJkZWQ5ODFkOWQ4MCIsInRhZyI6IiJ9`,
            "Location": `Habtoor Business Tower - Office 1403 - دبي مارينا - دبي - United Arab Emirates`,
            "image": `https://d3pfgrq26vmchc.cloudfront.net/public//storage/service_requests/1688831799scubadiver.jpg`,
            "Latitude": `25.08502149889435`,
            "Longitude": `55.141360749316426`,
            "icon": "{{ asset('') }}admin-assets/assets/img/technician-aval.png"
        },
        {
            "ItemId": `99`,
            "Name": `Sama Sports Services`,
            "Url": `https://sporologyapp.com/details/eyJpdiI6InBPL2lRdnRrSXdXK3JvOWNXdkVEbFE9PSIsInZhbHVlIjoiYmRySWgyeFpNbXlyK2k1WE4xd0FsUT09IiwibWFjIjoiNWM5NDY1ZjA4NmIyM2E1MWIwMDQyODkxYWIzZTU2NGY5MGQ1ZWE4ZDc4YThjMzU0NjgxNjc1ODQ4NWM3NGM0MiIsInRhZyI6IiJ9`,
            "Location": `78HW+2RQ - 1st St - Deira - Dubai - United Arab Emirates`,
            "image": `https://d3pfgrq26vmchc.cloudfront.net/public//storage/service_requests/1689054475sms.png`,
            "Latitude": `25.204819`,
            "Longitude": `55.270931`,
            "icon": "{{ asset('') }}admin-assets/assets/img/technician-not.png"
        },
        {
            "ItemId": `91`,
            "Name": `Koora Dome Dubai - Al Wasl Club`,
            "Url": `https://sporologyapp.com/details/eyJpdiI6IkZHbGdtR3IyVmo5K1orQXFUbWpMb0E9PSIsInZhbHVlIjoiTHVnekcvL3pxRUIzZVdXV0FwSk1Fdz09IiwibWFjIjoiYjA2Y2M5YzM2ZmVmNWVmNzFkM2ZhYzg1YzJhMmVhMDQ5MWYwMmI2YWJjNjkzMDQ5MWI3MTMyNTcxODAyMGZiNSIsInRhZyI6IiJ9`,
            "Location": `6898+2JW - Al Jaddaf - Dubai - United Arab Emirates`,
            "image": `https://d3pfgrq26vmchc.cloudfront.net/public//storage/service_requests/16889826574.png`,
            "Latitude": `25.2175155`,
            "Longitude": `55.3165768`,
            "icon": "{{ asset('') }}admin-assets/assets/img/technician-aval.png"
        }
    ];

        var map = null;
            var bounds = new google.maps.LatLngBounds();

            var addMarker = function (location, name, locationText, image, url, icon) {
                var marker = new google.maps.Marker({
                    map: map,
                    position: location,
                    title: name,
                    icon: icon
                });

                bounds.extend(marker.getPosition()); // Extend bounds with marker location

                // Optional: Adding info windows
                var infoWindow = new google.maps.InfoWindow({
                    content: '<div><strong>' + name + '</strong><br>' + locationText + '<br><img src="' + image + '" style="width:100px;"><br><a href="' + url + '" target="_blank">More Info</a></div>'
                });

                marker.addListener('click', function() {
                    infoWindow.open(map, marker);
                });
            };

            var initialize = function () {
                var mapCanvas = document.getElementById('map');
                var mapOptions = {
                    mapTypeId: google.maps.MapTypeId.ROADMAP,
                    scrollwheel: true,
                    disableDefaultUI: false, // Set to false to enable default controls
                    zoomControl: true
                };

                map = new google.maps.Map(mapCanvas, mapOptions);

                for (var d = 0, dl = destinations.length; d < dl; d++) {
                    addMarker(
                        new google.maps.LatLng(destinations[d].Latitude, destinations[d].Longitude),
                        destinations[d].Name,
                        destinations[d].Location,
                        destinations[d].image || "https://sporologyapp.com/public/front_end/assets/image/noimagenew.jpg",
                        destinations[d].Url,
                        destinations[d].icon // Using the icon from the array
                    );
                }

        map.fitBounds(bounds); // Fit the map to the bounds of the markers
    };

    google.maps.event.addDomListener(window, 'load', initialize);
});


$(document).ready(function() {
// This example requires the Visualization library. Include the libraries=visualization
// parameter when you first load the API. For example:
// <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&libraries=visualization">
let map, heatmap;

function initMap() {
  map = new google.maps.Map(document.getElementById("heatMap"), {
    zoom: 13,
    center: { lat: 37.775, lng: -122.434 },
    mapTypeId: google.maps.MapTypeId.ROADMAP,
    styles: [
                        {
                            "featureType":"water",
                            "elementType":"geometry.fill",
                            "stylers":[
                                {
                                    "color":"#d3d3d3"
                                }
                            ]
                        },
                        {
                            "featureType":"transit",
                            "stylers":[
                                {
                                    "color":"#808080"
                                },
                                {
                                    "visibility":"off"
                                }
                            ]
                        },
                        {
                            "featureType":"road.highway",
                            "elementType":"geometry.stroke",
                            "stylers":[
                                {
                                    "visibility":"on"
                                },
                                {
                                    "color":"#b3b3b3"
                                }
                            ]
                        },
                        {
                            "featureType":"road.highway",
                            "elementType":"geometry.fill",
                            "stylers":[
                                {
                                    "color":"#ffffff"
                                }
                            ]
                        },
                        {
                            "featureType":"road.local",
                            "elementType":"geometry.fill",
                            "stylers":[
                                {
                                    "visibility":"on"
                                },
                                {
                                    "color":"#ffffff"
                                },
                                {
                                    "weight":1.8
                                }
                            ]
                        },
                        {
                            "featureType":"road.local",
                            "elementType":"geometry.stroke",
                            "stylers":[
                                {
                                    "color":"#d7d7d7"
                                }
                            ]
                        },
                        {
                            "featureType":"poi",
                            "elementType":"geometry.fill",
                            "stylers":[
                                {
                                    "visibility":"on"
                                },
                                {
                                    "color":"#ebebeb"
                                }
                            ]
                        },
                        {
                            "featureType":"administrative",
                            "elementType":"geometry",
                            "stylers":[
                                {
                                    "color":"#a7a7a7"
                                }
                            ]
                        },
                        {
                            "featureType":"road.arterial",
                            "elementType":"geometry.fill",
                            "stylers":[
                                {
                                    "color":"#ffffff"
                                }
                            ]
                        },
                        {
                            "featureType":"road.arterial",
                            "elementType":"geometry.fill",
                            "stylers":[
                                {
                                    "color":"#ffffff"
                                }
                            ]
                        },
                        {
                            "featureType":"landscape",
                            "elementType":"geometry.fill",
                            "stylers":[
                                {
                                    "visibility":"on"
                                },
                                {
                                    "color":"#efefef"
                                }
                            ]
                        },
                        {
                            "featureType":"road",
                            "elementType":"labels.text.fill",
                            "stylers":[
                                {
                                    "color":"#696969"
                                }
                            ]
                        },
                        {
                            "featureType":"administrative",
                            "elementType":"labels.text.fill",
                            "stylers":[
                                {
                                    "visibility":"on"
                                },
                                {
                                    "color":"#737373"
                                }
                            ]
                        },
                        {
                            "featureType":"poi",
                            "elementType":"labels.icon",
                            "stylers":[
                                {
                                    "visibility":"off"
                                }
                            ]
                        },
                        {
                            "featureType":"poi",
                            "elementType":"labels",
                            "stylers":[
                                {
                                    "visibility":"off"
                                }
                            ]
                        },
                        {
                            "featureType":"road.arterial",
                            "elementType":"geometry.stroke",
                            "stylers":[
                                {
                                    "color":"#d6d6d6"
                                }
                            ]
                        },
                        {
                            "featureType":"road",
                            "elementType":"labels.icon",
                            "stylers":[
                                {
                                    "visibility":"off"
                                }
                            ]
                        },
                        {

                        },
                        {
                            "featureType":"poi",
                            "elementType":"geometry.fill",
                            "stylers":[
                                {
                                    "color":"#dadada"
                                }
                            ]
                        }
                        ]
  });
  heatmap = new google.maps.visualization.HeatmapLayer({
    data: getPoints(),
    map: map,
  });
}

// Heatmap data: 500 Points
function getPoints() {
  return [
    new google.maps.LatLng(37.782551, -122.445368),
    new google.maps.LatLng(37.782745, -122.444586),
    new google.maps.LatLng(37.782842, -122.443688),
    new google.maps.LatLng(37.782919, -122.442815),
    new google.maps.LatLng(37.782992, -122.442112),
    new google.maps.LatLng(37.7831, -122.441461),
    new google.maps.LatLng(37.783206, -122.440829),
    new google.maps.LatLng(37.783273, -122.440324),
    new google.maps.LatLng(37.783316, -122.440023),
    new google.maps.LatLng(37.783357, -122.439794),
    new google.maps.LatLng(37.783371, -122.439687),
    new google.maps.LatLng(37.783368, -122.439666),
    new google.maps.LatLng(37.783383, -122.439594),
    new google.maps.LatLng(37.783508, -122.439525),
    new google.maps.LatLng(37.783842, -122.439591),
    new google.maps.LatLng(37.784147, -122.439668),
    new google.maps.LatLng(37.784206, -122.439686),
    new google.maps.LatLng(37.784386, -122.43979),
    new google.maps.LatLng(37.784701, -122.439902),
    new google.maps.LatLng(37.784965, -122.439938),
    new google.maps.LatLng(37.78501, -122.439947),
    new google.maps.LatLng(37.78536, -122.439952),
    new google.maps.LatLng(37.785715, -122.44003),
    new google.maps.LatLng(37.786117, -122.440119),
    new google.maps.LatLng(37.786564, -122.440209),
    new google.maps.LatLng(37.786905, -122.44027),
    new google.maps.LatLng(37.786956, -122.440279),
    new google.maps.LatLng(37.800224, -122.43352),
    new google.maps.LatLng(37.800155, -122.434101),
    new google.maps.LatLng(37.80016, -122.43443),
    new google.maps.LatLng(37.800378, -122.434527),
    new google.maps.LatLng(37.800738, -122.434598),
    new google.maps.LatLng(37.800938, -122.43465),
    new google.maps.LatLng(37.801024, -122.434889),
    new google.maps.LatLng(37.800955, -122.435392),
    new google.maps.LatLng(37.800886, -122.435959),
    new google.maps.LatLng(37.800811, -122.436275),
    new google.maps.LatLng(37.800788, -122.436299),
    new google.maps.LatLng(37.800719, -122.436302),
    new google.maps.LatLng(37.800702, -122.436298),
    new google.maps.LatLng(37.800661, -122.436273),
    new google.maps.LatLng(37.800395, -122.436172),
    new google.maps.LatLng(37.800228, -122.436116),
    new google.maps.LatLng(37.800169, -122.43613),
    new google.maps.LatLng(37.800066, -122.436167),
    new google.maps.LatLng(37.784345, -122.422922),
    new google.maps.LatLng(37.784389, -122.422926),
    new google.maps.LatLng(37.784437, -122.422924),
    new google.maps.LatLng(37.784746, -122.422818),
    new google.maps.LatLng(37.785436, -122.422959),
    new google.maps.LatLng(37.78612, -122.423112),
    new google.maps.LatLng(37.786433, -122.423029),
    new google.maps.LatLng(37.786631, -122.421213),
    new google.maps.LatLng(37.78666, -122.421033),
    new google.maps.LatLng(37.786801, -122.420141),
    new google.maps.LatLng(37.786823, -122.420034),
    new google.maps.LatLng(37.786831, -122.419916),
    new google.maps.LatLng(37.787034, -122.418208),
    new google.maps.LatLng(37.787056, -122.418034),
    new google.maps.LatLng(37.787169, -122.417145),
    new google.maps.LatLng(37.787217, -122.416715),
    new google.maps.LatLng(37.786144, -122.416403),
    new google.maps.LatLng(37.785292, -122.416257),
    new google.maps.LatLng(37.780666, -122.390374),
    new google.maps.LatLng(37.780501, -122.391281),
    new google.maps.LatLng(37.780148, -122.392052),
    new google.maps.LatLng(37.780173, -122.391148),
    new google.maps.LatLng(37.780693, -122.390592),
    new google.maps.LatLng(37.781261, -122.391142),
    new google.maps.LatLng(37.781808, -122.39173),
    new google.maps.LatLng(37.78234, -122.392341),
    new google.maps.LatLng(37.782812, -122.393022),
    new google.maps.LatLng(37.7833, -122.393672),
    new google.maps.LatLng(37.783809, -122.394275),
    new google.maps.LatLng(37.784246, -122.394979),
    new google.maps.LatLng(37.784791, -122.395958),
    new google.maps.LatLng(37.785675, -122.396746),
    new google.maps.LatLng(37.786262, -122.39578),
    new google.maps.LatLng(37.786776, -122.395093),
    new google.maps.LatLng(37.787282, -122.394426),
    new google.maps.LatLng(37.787783, -122.393767),
    new google.maps.LatLng(37.788343, -122.393184),
    new google.maps.LatLng(37.788895, -122.392506),
    new google.maps.LatLng(37.789371, -122.391701),
    new google.maps.LatLng(37.789722, -122.390952),
    new google.maps.LatLng(37.790315, -122.390305),
    new google.maps.LatLng(37.790738, -122.389616),
    new google.maps.LatLng(37.779448, -122.438702),
    new google.maps.LatLng(37.779023, -122.438585),
    new google.maps.LatLng(37.778542, -122.438492),
    new google.maps.LatLng(37.7781, -122.438411),
    new google.maps.LatLng(37.777986, -122.438376),
    new google.maps.LatLng(37.77768, -122.438313),
    new google.maps.LatLng(37.777316, -122.438273),
    new google.maps.LatLng(37.777135, -122.438254),
    new google.maps.LatLng(37.776987, -122.438303),
    new google.maps.LatLng(37.776946, -122.438404),
    new google.maps.LatLng(37.776944, -122.438467),
    new google.maps.LatLng(37.776892, -122.438459),
    new google.maps.LatLng(37.776842, -122.438442),
    new google.maps.LatLng(37.776822, -122.438391),
    new google.maps.LatLng(37.776814, -122.438412),
    new google.maps.LatLng(37.776787, -122.438628),
    new google.maps.LatLng(37.776729, -122.43865),
    new google.maps.LatLng(37.776759, -122.438677),
    new google.maps.LatLng(37.776772, -122.438498),
    new google.maps.LatLng(37.776787, -122.438389),
    new google.maps.LatLng(37.776848, -122.438283),
    new google.maps.LatLng(37.77687, -122.438239),
    new google.maps.LatLng(37.777015, -122.438198),
    new google.maps.LatLng(37.777333, -122.438256),
    new google.maps.LatLng(37.777595, -122.438308),
    new google.maps.LatLng(37.777797, -122.438344),
    new google.maps.LatLng(37.77816, -122.438442),
    new google.maps.LatLng(37.778414, -122.438508),
    new google.maps.LatLng(37.778445, -122.438516),
    new google.maps.LatLng(37.778503, -122.438529),
    new google.maps.LatLng(37.778607, -122.438549),
    new google.maps.LatLng(37.77867, -122.438644),
    new google.maps.LatLng(37.778847, -122.438706),
    new google.maps.LatLng(37.77924, -122.438744),
    new google.maps.LatLng(37.779738, -122.438822),
    new google.maps.LatLng(37.780201, -122.438882),
    new google.maps.LatLng(37.7804, -122.438905),
    new google.maps.LatLng(37.780501, -122.438921),
    new google.maps.LatLng(37.780892, -122.438986),
    new google.maps.LatLng(37.781446, -122.439087),
    new google.maps.LatLng(37.781985, -122.439199),
    new google.maps.LatLng(37.782239, -122.439249),
    new google.maps.LatLng(37.782286, -122.439266),
    new google.maps.LatLng(37.797847, -122.429388),
    new google.maps.LatLng(37.797874, -122.42918),
    new google.maps.LatLng(37.797885, -122.429069),
    new google.maps.LatLng(37.797887, -122.42905),
    new google.maps.LatLng(37.797933, -122.428954),
    new google.maps.LatLng(37.798242, -122.42899),
    new google.maps.LatLng(37.798617, -122.429075),
    new google.maps.LatLng(37.798719, -122.429092),
    new google.maps.LatLng(37.798944, -122.429145),
    new google.maps.LatLng(37.79932, -122.429251),
    new google.maps.LatLng(37.79959, -122.429309),
    new google.maps.LatLng(37.799677, -122.429324),
    new google.maps.LatLng(37.799966, -122.42936),
    new google.maps.LatLng(37.800288, -122.42943),
    new google.maps.LatLng(37.800443, -122.429461),
    new google.maps.LatLng(37.800465, -122.429474),
    new google.maps.LatLng(37.800644, -122.42954),
    new google.maps.LatLng(37.800948, -122.42962),
    new google.maps.LatLng(37.801242, -122.429685),
    new google.maps.LatLng(37.801375, -122.429702),
    new google.maps.LatLng(37.8014, -122.429703),
    new google.maps.LatLng(37.801453, -122.429707),
    new google.maps.LatLng(37.801473, -122.429709),
    new google.maps.LatLng(37.801532, -122.429707),
    new google.maps.LatLng(37.801852, -122.429729),
    new google.maps.LatLng(37.802173, -122.429789),
    new google.maps.LatLng(37.802459, -122.429847),
    new google.maps.LatLng(37.802554, -122.429825),
    new google.maps.LatLng(37.802647, -122.429549),
    new google.maps.LatLng(37.802693, -122.429179),
    new google.maps.LatLng(37.802729, -122.428751),
    new google.maps.LatLng(37.766104, -122.409291),
    new google.maps.LatLng(37.766103, -122.409268),
    new google.maps.LatLng(37.766138, -122.409229),
    new google.maps.LatLng(37.766183, -122.409231),
    new google.maps.LatLng(37.766153, -122.409276),
    new google.maps.LatLng(37.766005, -122.409365),
    new google.maps.LatLng(37.765897, -122.40957),
    new google.maps.LatLng(37.765767, -122.409739),
    new google.maps.LatLng(37.765693, -122.410389),
    new google.maps.LatLng(37.765615, -122.411201),
    new google.maps.LatLng(37.765533, -122.412121),
    new google.maps.LatLng(37.765467, -122.412939),
    new google.maps.LatLng(37.765444, -122.414821),
    new google.maps.LatLng(37.765444, -122.414964),
    new google.maps.LatLng(37.765318, -122.415424),
    new google.maps.LatLng(37.763961, -122.415296),
    new google.maps.LatLng(37.763115, -122.415196),
    new google.maps.LatLng(37.762967, -122.415183),
    new google.maps.LatLng(37.762278, -122.415127),
    new google.maps.LatLng(37.761675, -122.415055),
    new google.maps.LatLng(37.760932, -122.414988),
    new google.maps.LatLng(37.759337, -122.414862),
    new google.maps.LatLng(37.773187, -122.421922),
    new google.maps.LatLng(37.773043, -122.422118),
    new google.maps.LatLng(37.773007, -122.422165),
    new google.maps.LatLng(37.772979, -122.422219),
    new google.maps.LatLng(37.772865, -122.422394),
    new google.maps.LatLng(37.772779, -122.422503),
    new google.maps.LatLng(37.772676, -122.422701),
    new google.maps.LatLng(37.772606, -122.422806),
    new google.maps.LatLng(37.772566, -122.42284),
    new google.maps.LatLng(37.772508, -122.422852),
    new google.maps.LatLng(37.772387, -122.423011),
    new google.maps.LatLng(37.772099, -122.423328),
    new google.maps.LatLng(37.771704, -122.423783),
    new google.maps.LatLng(37.771481, -122.424081),
    new google.maps.LatLng(37.7714, -122.424179),
    new google.maps.LatLng(37.771352, -122.42422),
    new google.maps.LatLng(37.771248, -122.424327),
    new google.maps.LatLng(37.770904, -122.424781),
    new google.maps.LatLng(37.77052, -122.425283),
    new google.maps.LatLng(37.770337, -122.425553),
    new google.maps.LatLng(37.770128, -122.425832),
    new google.maps.LatLng(37.769756, -122.426331),
    new google.maps.LatLng(37.7693, -122.426902),
    new google.maps.LatLng(37.769132, -122.427065),
    new google.maps.LatLng(37.769092, -122.427103),
    new google.maps.LatLng(37.768979, -122.427172),
    new google.maps.LatLng(37.768595, -122.427634),
    new google.maps.LatLng(37.768372, -122.427913),
    new google.maps.LatLng(37.768337, -122.427961),
    new google.maps.LatLng(37.768244, -122.428138),
    new google.maps.LatLng(37.767942, -122.428581),
    new google.maps.LatLng(37.767482, -122.429094),
    new google.maps.LatLng(37.767031, -122.429606),
    new google.maps.LatLng(37.766732, -122.429986),
    new google.maps.LatLng(37.76668, -122.430058),
    new google.maps.LatLng(37.766633, -122.430109),
    new google.maps.LatLng(37.76658, -122.430211),
    new google.maps.LatLng(37.766367, -122.430594),
    new google.maps.LatLng(37.76591, -122.431137),
    new google.maps.LatLng(37.765353, -122.431806),
    new google.maps.LatLng(37.764962, -122.432298),
    new google.maps.LatLng(37.764868, -122.432486),
    new google.maps.LatLng(37.764518, -122.432913),
    new google.maps.LatLng(37.763435, -122.434173),
    new google.maps.LatLng(37.762847, -122.434953),
    new google.maps.LatLng(37.762291, -122.435935),
    new google.maps.LatLng(37.762224, -122.436074),
    new google.maps.LatLng(37.761957, -122.436892),
    new google.maps.LatLng(37.761652, -122.438886),
    new google.maps.LatLng(37.761284, -122.439955),
    new google.maps.LatLng(37.76121, -122.440068),
    new google.maps.LatLng(37.761064, -122.44072),
    new google.maps.LatLng(37.76104, -122.441411),
    new google.maps.LatLng(37.761048, -122.442324),
    new google.maps.LatLng(37.760851, -122.443118),
    new google.maps.LatLng(37.759977, -122.444591),
    new google.maps.LatLng(37.759913, -122.444698),
    new google.maps.LatLng(37.759623, -122.445065),
    new google.maps.LatLng(37.758902, -122.445158),
    new google.maps.LatLng(37.758428, -122.44457),
    new google.maps.LatLng(37.757687, -122.44334),
    new google.maps.LatLng(37.757583, -122.44324),
    new google.maps.LatLng(37.757019, -122.442787),
    new google.maps.LatLng(37.756603, -122.442322),
    new google.maps.LatLng(37.75638, -122.441602),
    new google.maps.LatLng(37.75579, -122.441382),
    new google.maps.LatLng(37.754493, -122.442133),
    new google.maps.LatLng(37.754361, -122.442206),
    new google.maps.LatLng(37.753719, -122.44265),
    new google.maps.LatLng(37.753096, -122.442915),
    new google.maps.LatLng(37.751617, -122.443211),
    new google.maps.LatLng(37.751496, -122.443246),
    new google.maps.LatLng(37.750733, -122.443428),
    new google.maps.LatLng(37.750126, -122.443536),
    new google.maps.LatLng(37.750103, -122.443784),
    new google.maps.LatLng(37.75039, -122.44401),
    new google.maps.LatLng(37.750448, -122.444013),
    new google.maps.LatLng(37.750536, -122.44404),
    new google.maps.LatLng(37.750493, -122.444141),
    new google.maps.LatLng(37.790859, -122.402808),
    new google.maps.LatLng(37.790864, -122.402768),
    new google.maps.LatLng(37.790995, -122.402539),
    new google.maps.LatLng(37.791148, -122.402172),
    new google.maps.LatLng(37.791385, -122.401312),
    new google.maps.LatLng(37.791405, -122.400776),
    new google.maps.LatLng(37.791288, -122.400528),
    new google.maps.LatLng(37.791113, -122.400441),
    new google.maps.LatLng(37.791027, -122.400395),
    new google.maps.LatLng(37.791094, -122.400311),
    new google.maps.LatLng(37.791211, -122.400183),
    new google.maps.LatLng(37.79106, -122.399334),
    new google.maps.LatLng(37.790538, -122.398718),
    new google.maps.LatLng(37.790095, -122.398086),
    new google.maps.LatLng(37.789644, -122.39736),
    new google.maps.LatLng(37.789254, -122.396844),
    new google.maps.LatLng(37.788855, -122.396397),
    new google.maps.LatLng(37.788483, -122.395963),
    new google.maps.LatLng(37.788015, -122.395365),
    new google.maps.LatLng(37.787558, -122.394735),
    new google.maps.LatLng(37.787472, -122.394323),
    new google.maps.LatLng(37.78763, -122.394025),
    new google.maps.LatLng(37.787767, -122.393987),
    new google.maps.LatLng(37.787486, -122.394452),
    new google.maps.LatLng(37.786977, -122.395043),
    new google.maps.LatLng(37.786583, -122.395552),
    new google.maps.LatLng(37.78654, -122.39561),
    new google.maps.LatLng(37.786516, -122.395659),
    new google.maps.LatLng(37.786378, -122.395707),
    new google.maps.LatLng(37.786044, -122.395362),
    new google.maps.LatLng(37.785598, -122.394715),
    new google.maps.LatLng(37.785321, -122.394361),
    new google.maps.LatLng(37.785207, -122.394236),
    new google.maps.LatLng(37.785751, -122.394062),
    new google.maps.LatLng(37.785996, -122.393881),
    new google.maps.LatLng(37.786092, -122.39383),
    new google.maps.LatLng(37.785998, -122.393899),
    new google.maps.LatLng(37.785114, -122.394365),
    new google.maps.LatLng(37.785022, -122.394441),
    new google.maps.LatLng(37.784823, -122.394635),
    new google.maps.LatLng(37.784719, -122.394629),
    new google.maps.LatLng(37.785069, -122.394176),
    new google.maps.LatLng(37.7855, -122.39365),
    new google.maps.LatLng(37.78577, -122.393291),
    new google.maps.LatLng(37.785839, -122.393159),
    new google.maps.LatLng(37.782651, -122.400628),
    new google.maps.LatLng(37.782616, -122.400599),
    new google.maps.LatLng(37.782702, -122.40047),
    new google.maps.LatLng(37.782915, -122.400192),
    new google.maps.LatLng(37.783137, -122.399887),
    new google.maps.LatLng(37.783414, -122.399519),
    new google.maps.LatLng(37.783629, -122.399237),
    new google.maps.LatLng(37.783688, -122.399157),
    new google.maps.LatLng(37.783716, -122.399106),
    new google.maps.LatLng(37.783798, -122.399072),
    new google.maps.LatLng(37.783997, -122.399186),
    new google.maps.LatLng(37.784271, -122.399538),
    new google.maps.LatLng(37.784577, -122.399948),
    new google.maps.LatLng(37.784828, -122.40026),
    new google.maps.LatLng(37.784999, -122.400477),
    new google.maps.LatLng(37.785113, -122.400651),
    new google.maps.LatLng(37.785155, -122.400703),
    new google.maps.LatLng(37.785192, -122.400749),
    new google.maps.LatLng(37.785278, -122.400839),
    new google.maps.LatLng(37.785387, -122.400857),
    new google.maps.LatLng(37.785478, -122.40089),
    new google.maps.LatLng(37.785526, -122.401022),
    new google.maps.LatLng(37.785598, -122.401148),
    new google.maps.LatLng(37.785631, -122.401202),
    new google.maps.LatLng(37.78566, -122.401267),
    new google.maps.LatLng(37.803986, -122.426035),
    new google.maps.LatLng(37.804102, -122.425089),
    new google.maps.LatLng(37.804211, -122.424156),
    new google.maps.LatLng(37.803861, -122.423385),
    new google.maps.LatLng(37.803151, -122.423214),
    new google.maps.LatLng(37.802439, -122.423077),
    new google.maps.LatLng(37.80174, -122.422905),
    new google.maps.LatLng(37.801069, -122.422785),
    new google.maps.LatLng(37.800345, -122.422649),
    new google.maps.LatLng(37.799633, -122.422603),
    new google.maps.LatLng(37.79975, -122.4217),
    new google.maps.LatLng(37.799885, -122.420854),
    new google.maps.LatLng(37.799209, -122.420607),
    new google.maps.LatLng(37.795656, -122.400395),
    new google.maps.LatLng(37.795203, -122.400304),
    new google.maps.LatLng(37.778738, -122.415584),
    new google.maps.LatLng(37.778812, -122.415189),
    new google.maps.LatLng(37.778824, -122.415092),
    new google.maps.LatLng(37.778833, -122.414932),
    new google.maps.LatLng(37.778834, -122.414898),
    new google.maps.LatLng(37.77874, -122.414757),
    new google.maps.LatLng(37.778501, -122.414433),
    new google.maps.LatLng(37.778182, -122.414026),
    new google.maps.LatLng(37.777851, -122.413623),
    new google.maps.LatLng(37.777486, -122.413166),
    new google.maps.LatLng(37.777109, -122.412674),
    new google.maps.LatLng(37.776743, -122.412186),
    new google.maps.LatLng(37.77644, -122.4118),
    new google.maps.LatLng(37.776295, -122.411614),
    new google.maps.LatLng(37.776158, -122.41144),
    new google.maps.LatLng(37.775806, -122.410997),
    new google.maps.LatLng(37.775422, -122.410484),
    new google.maps.LatLng(37.775126, -122.410087),
    new google.maps.LatLng(37.775012, -122.409854),
    new google.maps.LatLng(37.775164, -122.409573),
    new google.maps.LatLng(37.775498, -122.40918),
    new google.maps.LatLng(37.775868, -122.40873),
    new google.maps.LatLng(37.776256, -122.40824),
    new google.maps.LatLng(37.776519, -122.407928),
    new google.maps.LatLng(37.776539, -122.407904),
    new google.maps.LatLng(37.776595, -122.407854),
    new google.maps.LatLng(37.776853, -122.407547),
    new google.maps.LatLng(37.777234, -122.407087),
    new google.maps.LatLng(37.777644, -122.406558),
    new google.maps.LatLng(37.778066, -122.406017),
    new google.maps.LatLng(37.778468, -122.405499),
    new google.maps.LatLng(37.778866, -122.404995),
    new google.maps.LatLng(37.779295, -122.404455),
    new google.maps.LatLng(37.779695, -122.40395),
    new google.maps.LatLng(37.779982, -122.403584),
    new google.maps.LatLng(37.780295, -122.403223),
    new google.maps.LatLng(37.780664, -122.402766),
    new google.maps.LatLng(37.781043, -122.402288),
    new google.maps.LatLng(37.781399, -122.401823),
    new google.maps.LatLng(37.781727, -122.401407),
    new google.maps.LatLng(37.781853, -122.401247),
    new google.maps.LatLng(37.781894, -122.401195),
    new google.maps.LatLng(37.782076, -122.400977),
    new google.maps.LatLng(37.782338, -122.400603),
    new google.maps.LatLng(37.782666, -122.400133),
    new google.maps.LatLng(37.783048, -122.399634),
    new google.maps.LatLng(37.78345, -122.399198),
    new google.maps.LatLng(37.783791, -122.398998),
    new google.maps.LatLng(37.784177, -122.398959),
    new google.maps.LatLng(37.784388, -122.398971),
    new google.maps.LatLng(37.784404, -122.399128),
    new google.maps.LatLng(37.784586, -122.399524),
    new google.maps.LatLng(37.784835, -122.399927),
    new google.maps.LatLng(37.785116, -122.400307),
    new google.maps.LatLng(37.785282, -122.400539),
    new google.maps.LatLng(37.785346, -122.400692),
    new google.maps.LatLng(37.765769, -122.407201),
    new google.maps.LatLng(37.76579, -122.407414),
    new google.maps.LatLng(37.765802, -122.407755),
    new google.maps.LatLng(37.765791, -122.408219),
    new google.maps.LatLng(37.765763, -122.408759),
    new google.maps.LatLng(37.765726, -122.409348),
    new google.maps.LatLng(37.765716, -122.409882),
    new google.maps.LatLng(37.765708, -122.410202),
    new google.maps.LatLng(37.765705, -122.410253),
    new google.maps.LatLng(37.765707, -122.410369),
    new google.maps.LatLng(37.765692, -122.41072),
    new google.maps.LatLng(37.765699, -122.411215),
    new google.maps.LatLng(37.765687, -122.411789),
    new google.maps.LatLng(37.765666, -122.412373),
    new google.maps.LatLng(37.765598, -122.412883),
    new google.maps.LatLng(37.765543, -122.413039),
    new google.maps.LatLng(37.765532, -122.413125),
    new google.maps.LatLng(37.7655, -122.413553),
    new google.maps.LatLng(37.765448, -122.414053),
    new google.maps.LatLng(37.765388, -122.414645),
    new google.maps.LatLng(37.765323, -122.41525),
    new google.maps.LatLng(37.765303, -122.415847),
    new google.maps.LatLng(37.765251, -122.416439),
    new google.maps.LatLng(37.765204, -122.41702),
    new google.maps.LatLng(37.765172, -122.417556),
    new google.maps.LatLng(37.765164, -122.418075),
    new google.maps.LatLng(37.765153, -122.418618),
    new google.maps.LatLng(37.765136, -122.419112),
    new google.maps.LatLng(37.765129, -122.419378),
    new google.maps.LatLng(37.765119, -122.419481),
    new google.maps.LatLng(37.7651, -122.419852),
    new google.maps.LatLng(37.765083, -122.420349),
    new google.maps.LatLng(37.765045, -122.42093),
    new google.maps.LatLng(37.764992, -122.421481),
    new google.maps.LatLng(37.76498, -122.421695),
    new google.maps.LatLng(37.764993, -122.421843),
    new google.maps.LatLng(37.764986, -122.422255),
    new google.maps.LatLng(37.764975, -122.422823),
    new google.maps.LatLng(37.764939, -122.423411),
    new google.maps.LatLng(37.764902, -122.424014),
    new google.maps.LatLng(37.764853, -122.424576),
    new google.maps.LatLng(37.764826, -122.424922),
    new google.maps.LatLng(37.764796, -122.425375),
    new google.maps.LatLng(37.764782, -122.425869),
    new google.maps.LatLng(37.764768, -122.426089),
    new google.maps.LatLng(37.764766, -122.426117),
    new google.maps.LatLng(37.764723, -122.426276),
    new google.maps.LatLng(37.764681, -122.426649),
    new google.maps.LatLng(37.782012, -122.4042),
    new google.maps.LatLng(37.781574, -122.404911),
    new google.maps.LatLng(37.781055, -122.405597),
    new google.maps.LatLng(37.780479, -122.406341),
    new google.maps.LatLng(37.779996, -122.406939),
    new google.maps.LatLng(37.779459, -122.407613),
    new google.maps.LatLng(37.778953, -122.408228),
    new google.maps.LatLng(37.778409, -122.408839),
    new google.maps.LatLng(37.777842, -122.409501),
    new google.maps.LatLng(37.777334, -122.410181),
    new google.maps.LatLng(37.776809, -122.410836),
    new google.maps.LatLng(37.77624, -122.411514),
    new google.maps.LatLng(37.775725, -122.412145),
    new google.maps.LatLng(37.77519, -122.412805),
    new google.maps.LatLng(37.774672, -122.413464),
    new google.maps.LatLng(37.774084, -122.414186),
    new google.maps.LatLng(37.773533, -122.413636),
    new google.maps.LatLng(37.773021, -122.413009),
    new google.maps.LatLng(37.772501, -122.412371),
    new google.maps.LatLng(37.771964, -122.411681),
    new google.maps.LatLng(37.771479, -122.411078),
    new google.maps.LatLng(37.770992, -122.410477),
    new google.maps.LatLng(37.770467, -122.409801),
    new google.maps.LatLng(37.77009, -122.408904),
    new google.maps.LatLng(37.769657, -122.408103),
    new google.maps.LatLng(37.769132, -122.407276),
    new google.maps.LatLng(37.768564, -122.406469),
    new google.maps.LatLng(37.76798, -122.405745),
    new google.maps.LatLng(37.76738, -122.405299),
    new google.maps.LatLng(37.766604, -122.405297),
    new google.maps.LatLng(37.765838, -122.4052),
    new google.maps.LatLng(37.765139, -122.405139),
    new google.maps.LatLng(37.764457, -122.405094),
    new google.maps.LatLng(37.763716, -122.405142),
    new google.maps.LatLng(37.762932, -122.405398),
    new google.maps.LatLng(37.762126, -122.405813),
    new google.maps.LatLng(37.761344, -122.406215),
    new google.maps.LatLng(37.760556, -122.406495),
    new google.maps.LatLng(37.759732, -122.406484),
    new google.maps.LatLng(37.75891, -122.406228),
    new google.maps.LatLng(37.758182, -122.405695),
    new google.maps.LatLng(37.757676, -122.405118),
    new google.maps.LatLng(37.757039, -122.404346),
    new google.maps.LatLng(37.756335, -122.403719),
    new google.maps.LatLng(37.755503, -122.403406),
    new google.maps.LatLng(37.754665, -122.403242),
    new google.maps.LatLng(37.753837, -122.403172),
    new google.maps.LatLng(37.752986, -122.403112),
    new google.maps.LatLng(37.751266, -122.403355),
  ];
}

// window.initMap = initMap;
google.maps.event.addDomListener(window, 'load', initMap);

});

</script>

<script>
    const serviceBookings = @json($serviceBookings);

    const labels = Object.keys(serviceBookings);
    const data = Object.values(serviceBookings);

    new Chart(document.getElementById('pieChartnew'), {
        type: 'pie',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                backgroundColor: ['#4D9ED0', '#3580B4', '#63C7BC', '#FDAB41', '#FF6384', '#36A2EB']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                    labels: {
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                }
            }
        }
    });
</script>



<script>
    const productBookings = @json($productBookings);

    const productLabels = Object.keys(productBookings);
    const productData = Object.values(productBookings);

    new Chart(document.getElementById('productsChart'), {
        type: 'bar',
        data: {
            labels: productLabels,
            datasets: [{
                label: 'Bookings',
                data: productData,
                backgroundColor: [
                    '#3580B4', '#45A9BB', '#63C7BC', '#FDAB41',
                    '#FF6384', '#4BC0C0', '#36A2EB', '#9966FF'  // Add more if needed
                ],
                borderColor: 'rgba(0, 0, 0, 0.1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            indexAxis: 'y',
            scales: {
                x: {
                    beginAtZero: true,
                    grid: { display: false, drawBorder: false },
                    ticks: { display: false }
                },
                y: {
                    grid: { display: false, drawBorder: false },
                    ticks: { display: true }
                }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });
</script>

<script>
    const bookingsLabels = @json($bookingsLabels);  // e.g. ['Mon', 'Tue', 'Wed', ...]
    const bookingsData = @json($bookingsPerDay);    // e.g. [5, 3, 2, 0, 7, 4, 1]

    new Chart(document.getElementById('bookingdaily'), {
        type: 'bar',
        data: {
            labels: bookingsLabels,
            datasets: [{
                label: 'Booking',
                data: bookingsData,
                backgroundColor: '#3580B4',
                borderColor: '#3580B4',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                title: { display: false }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    grid: {
                        display: false,
                        drawBorder: true
                    },
                    ticks: {
                        display: true
                    }
                },
                y: {
                    display: false,
                    grid: {
                        display: false,
                        drawBorder: false
                    },
                    ticks: {
                        display: true
                    }
                }
            }
        }
    });
</script>




<script>
  const revenueLabels = @json($revenueLabels);    // ['January', 'February', ...]
  const revenueData = @json($revenueData);        // [35000, 42000, ...]

  new Chart(document.getElementById('revenuemonthly'), {
    type: 'line',
    data: {
      labels: revenueLabels,
      datasets: [{
        label: 'Revenue',
        data: revenueData,
        borderColor: '#3580B4',
        backgroundColor: '#E6F5FF',
        tension: 0.3,
        fill: true,
        pointBackgroundColor: '#3580B4',
        borderWidth: 3
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        title: { display: false }
      },
      scales: {
        x: {
          beginAtZero: true,
          grid: {
            display: false,
            drawBorder: true
          }
        },
        y: {
          grid: {
            display: false,
            drawBorder: false
          },
          ticks: {
            display: true
          }
        }
      }
    }
  });
</script>


@stop