@extends('welcome')

@section('contenido')

@if(auth()->user()->rol === 'admin')

    <div class="page-wrapper">   
    <!-- ============================================================== -->
    <!-- Container fluid  -->
    <!-- ============================================================== -->
    <div class="container-fluid">
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">Inicio</h3>
            {{-- <h6>Modifica tus datos y guarda</h6> --}}
        </div>
        <div class="col-md-7 align-self-center">
            {{-- <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Home</a></li>
                <li class="breadcrumb-item">Forms</li>
                <li class="breadcrumb-item active">Form float input</li>
            </ol> --}}
        </div>
        <div class="">
            <button class="right-side-toggle waves-effect waves-light btn-inverse btn btn-circle btn-sm pull-right m-l-10"><i class="ti-settings text-white"></i></button>
        </div>
    </div>
    <form method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row">
        <div class="col-md-6">
            <div class="card card-body">
                {{-- <h3 class="box-title m-b-0">Tus datos</h3> --}}
                <div class="row">
                    <div class="col-sm-12 col-xs-12">
                        <div class="form-group">
                            <label>Teléfono</label>
                            <input type="text" 
                                   class="form-control" 
                                   placeholder="Teléfono"
                                   name="telefono"
                                   value="{{$ajustes->telefono}}">
                        </div>
                        <div class="form-group">
                            <label>Dirección</label>
                            <input type="text" 
                                   class="form-control"  
                                   placeholder="Dirección"
                                   name="direccion"
                                   value="{{$ajustes->direccion}}">
                        </div>
                        <div class="form-group">
                            <label>Moneda</label>
                            <input type="text" 
                                   class="form-control"  
                                   placeholder="Moneda"
                                   name="moneda"
                                   value="{{$ajustes->moneda}}">
                        </div>
                        <div class="form-group">
                            <label class="form-group">Zona Horaria</label>
                            <select class="form-control" id="inlineFormCustomSelect">
                                <option value="{{$ajustes->zona_horaria}}">{{$ajustes->zona_horaria}}</option>
                                <option value="America/Mazatlan">America/Mazatlan</option>
                                <option value="America/Guatemala">America/Guatemala</option>
                                <option value="America/La_Paz">America/La_Paz</option>
                                <option value="America/Chihuahua">America/Chihuahua</option>
                                <option value="America/Monterrey">America/Monterrey</option>
                            </select>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-body">
                <h3 class="box-title m-b-0">Logo</h3>
                <div class="row">
                    <div class="col-sm-12 col-xs-12">
                        
                        <div class="form-group row">
                            <label class="col-sm-3 text-right control-label col-form-label">
                                   Logo
                            </label>
                            <div class="col-sm-9">
                                <input type="file" 
                                       class="form-control" 
                                       id="logo" 
                                       placeholder="Tu Logo"
                                       name="logo">
                                <img src="{{url('storage/logo.png')}}" width="256px" class="p-4">
                            </div>
                        </div> 
                        
                    </div>
                </div>
            </div>
        </div>
        <button type="submit" class="btn btn-success waves-effect waves-light m-r-10">
            Guardar
        </button>
        <button type="submit" class="btn btn-inverse waves-effect waves-light">
            Cancelar
        </button>
    </form>

    <!-- ============================================================== -->
    <!-- End Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    
        <!-- ============================================================== -->
        <!-- Start Page Content -->
        <!-- ============================================================== -->

        <!-- ============================================================== -->
        <!-- End PAge Content -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Right sidebar -->
        <!-- ============================================================== -->
        <!-- .right-sidebar -->
        <div class="right-sidebar">
            <div class="slimscrollright">
                <div class="rpanel-title"> Service Panel <span><i class="ti-close right-side-toggle"></i></span> </div>
                <div class="r-panel-body">
                    <ul id="themecolors" class="m-t-20">
                        <li><b>With Light sidebar</b></li>
                        <li><a href="javascript:void(0)" data-theme="default" class="default-theme">1</a></li>
                        <li><a href="javascript:void(0)" data-theme="green" class="green-theme">2</a></li>
                        <li><a href="javascript:void(0)" data-theme="red" class="red-theme">3</a></li>
                        <li><a href="javascript:void(0)" data-theme="blue" class="blue-theme">4</a></li>
                        <li><a href="javascript:void(0)" data-theme="purple" class="purple-theme">5</a></li>
                        <li><a href="javascript:void(0)" data-theme="megna" class="megna-theme">6</a></li>
                        <li class="d-block m-t-30"><b>With Dark sidebar</b></li>
                        <li><a href="javascript:void(0)" data-theme="default-dark" class="default-dark-theme working">7</a></li>
                        <li><a href="javascript:void(0)" data-theme="green-dark" class="green-dark-theme">8</a></li>
                        <li><a href="javascript:void(0)" data-theme="red-dark" class="red-dark-theme">9</a></li>
                        <li><a href="javascript:void(0)" data-theme="blue-dark" class="blue-dark-theme">10</a></li>
                        <li><a href="javascript:void(0)" data-theme="purple-dark" class="purple-dark-theme">11</a></li>
                        <li><a href="javascript:void(0)" data-theme="megna-dark" class="megna-dark-theme ">12</a></li>
                    </ul>
                    <ul class="m-t-20 chatonline">
                        <li><b>Chat option</b></li>
                        <li>
                            <a href="javascript:void(0)"><img src="../assets/images/users/1.jpg" alt="user-img" class="img-circle"> <span>Varun Dhavan <small class="text-success">online</small></span></a>
                        </li>
                        <li>
                            <a href="javascript:void(0)"><img src="../assets/images/users/2.jpg" alt="user-img" class="img-circle"> <span>Genelia Deshmukh <small class="text-warning">Away</small></span></a>
                        </li>
                        <li>
                            <a href="javascript:void(0)"><img src="../assets/images/users/3.jpg" alt="user-img" class="img-circle"> <span>Ritesh Deshmukh <small class="text-danger">Busy</small></span></a>
                        </li>
                        <li>
                            <a href="javascript:void(0)"><img src="../assets/images/users/4.jpg" alt="user-img" class="img-circle"> <span>Arijit Sinh <small class="text-muted">Offline</small></span></a>
                        </li>
                        <li>
                            <a href="javascript:void(0)"><img src="../assets/images/users/5.jpg" alt="user-img" class="img-circle"> <span>Govinda Star <small class="text-success">online</small></span></a>
                        </li>
                        <li>
                            <a href="javascript:void(0)"><img src="../assets/images/users/6.jpg" alt="user-img" class="img-circle"> <span>John Abraham<small class="text-success">online</small></span></a>
                        </li>
                        <li>
                            <a href="javascript:void(0)"><img src="../assets/images/users/7.jpg" alt="user-img" class="img-circle"> <span>Hritik Roshan<small class="text-success">online</small></span></a>
                        </li>
                        <li>
                            <a href="javascript:void(0)"><img src="../assets/images/users/8.jpg" alt="user-img" class="img-circle"> <span>Pwandeep rajan <small class="text-success">online</small></span></a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- ============================================================== -->
        <!-- End Right sidebar -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Container fluid  -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- footer -->
    <!-- ============================================================== -->
    <footer class="footer">
        © 2017 Admin Pro by wrappixel.com
    </footer>
    <!-- ============================================================== -->
    <!-- End footer -->
    <!-- ============================================================== -->
    </div>

@endif

@endsection