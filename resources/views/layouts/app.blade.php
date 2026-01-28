<!DOCTYPE html>
<!--
Author: Keenthemes
Product Name: Metronic - Bootstrap 5 HTML, VueJS, React, Angular & Laravel Admin Dashboard Theme
Purchase: https://1.envato.market/EA4JP
Website: http://www.keenthemes.com
Contact: support@keenthemes.com
Follow: www.twitter.com/keenthemes
Dribbble: www.dribbble.com/keenthemes
Like: www.facebook.com/keenthemes
License: For each use you must have a valid license purchased only from above link in order to legally use the theme for your project.
-->
<html>
    <!--begin::Head-->

    <head>
        <base href="">
        <title>Aboutalaat</title>
        <meta charset="utf-8" />
        <meta name="description" content="Aboutalaat" />
        <meta name="keywords" content="Aboutalaat" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta property="og:locale" content="en_EG" />
        <meta property="og:type" content="article" />
        <meta property="og:title" content="Aboutalaat" />
        <meta property="og:url" content="http://Aboutalaat.com.eg" />
        <meta property="og:site_name" content="Aboutalaat" />
        <link rel="shortcut icon" href="{{ asset('themes/theme_back/assets/media/logos/favicon.png')}}" />
        <!--begin::Fonts-->
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;500;700;800;900&display=swap"
              rel="stylesheet" />
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
        <!--end::Fonts-->
        <!--begin::Page Vendor Stylesheets(used by this page)-->
        <link href="{{ asset('themes/theme_back/assets/plugins/custom/fullcalendar/fullcalendar.bundle.css')}}"
              rel="stylesheet" type="text/css" />
        <link href="{{ asset('themes/theme_back/assets/plugins/custom/datatables/datatables.bundle.css')}}" rel="stylesheet"
              type="text/css" />
        <!--end::Page Vendor Stylesheets-->
        <!--begin::Global Stylesheets Bundle(used by all pages)-->
        <link href="{{ asset('themes/theme_back/assets/plugins/global/plugins.bundle.css')}}" rel="stylesheet"
              type="text/css" />
        <link href="{{ asset('themes/theme_back/assets/css/style.bundle.css')}}" rel="stylesheet" type="text/css" />


        <link href="{{ asset('themes/theme_back/assets/css/prifix.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('themes/theme_back/assets/css/print.css')}}" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" href="{{asset('themes/theme_back/assets/cropit/cropit.css')}}">


        <!--end::Global Stylesheets Bundle-->

    </head>
    <!--end::Head-->
    <!--begin::Body-->

    <body id="kt_body" class="header-fixed header-tablet-and-mobile-fixed toolbar-enabled">
        <!--begin::Main-->
        <!--begin::Root-->
        <div class="d-flex flex-column flex-root">
            <!--begin::Page-->
            <div class="page d-flex flex-row flex-column-fluid">
                <!--begin::Wrapper-->
                <div class="wrapper d-flex flex-column flex-row-fluid" id="kt_wrapper">
                    <!--begin::Header-->
                    @include('backend::layouts.main_menu')

                    <!--end::Header-->

                    <!--begin::Container-->
                    <div id="kt_content_container" class="d-flex flex-column-fluid align-items-start container-xxl">
                        <!--begin::Post-->
                        <div class="content flex-row-fluid" id="kt_content">
                            {{ $slot }}

                        </div>
                        <!--end::Post-->
                    </div>
                    <!--end::Container-->
                    <!--begin::Footer-->
                    <div class="footer py-4 d-flex flex-lg-column" id="kt_footer">
                        <!--begin::Container-->
                        <div
                            class="container-xxl d-flex flex-column flex-md-row align-items-center justify-content-between">
                            <!--begin::Copyright-->
                            <div class="text-dark order-2 order-md-1 copyright">
                                <span class="text-muted fw-bold me-1">©{{date('Y')}}</span>
                                <span class="text-muted fw-bold me-1">Aboutalaat</span>
                                <!-- <a href="" target="_blank" class="text-gray-800 text-hover-primary">Prifix</a> -->
                            </div>
                            <!--end::Copyright-->
                            <!--begin::Menu-->

                            <!--end::Menu-->
                        </div>
                        <!--end::Container-->
                    </div>
                    <!--end::Footer-->
                </div>
                <!--end::Wrapper-->
            </div>
            <!--end::Page-->
        </div>
        <!--end::Root-->
        <!--begin::Drawers-->
        <!--begin::Activities drawer-->

        <div class="footer_print" style="display: none">
            Printed by ({{ Auth::user()->name }})
        </div>
        <!--end::Modal - Invite Friend-->
        <!--end::Modals-->
        <!--begin::Javascript-->
        <script>
            var hostUrl = "assets/";
        </script>
        <!--begin::Global Javascript Bundle(used by all pages)-->
        <script src="{{ asset('themes/theme_back/assets/plugins/global/plugins.bundle.js')}}"></script>
        <script src="{{ asset('themes/theme_back/assets/js/scripts.bundle.js')}}"></script>
        <!--end::Global Javascript Bundle-->
        <!--begin::Page Vendors Javascript(used by this page)-->
        <script src="{{ asset('themes/theme_back/assets/plugins/custom/fullcalendar/fullcalendar.bundle.js')}}"></script>
        <script src="{{ asset('themes/theme_back/assets/plugins/custom/datatables/datatables.bundle.js')}}"></script>
        <!--end::Page Vendors Javascript-->
        <!--begin::Page Custom Javascript(used by this page)-->
        <script src="{{ asset('themes/theme_back/assets/js/widgets.bundle.js')}}"></script>
        <script src="{{ asset('themes/theme_back/assets/js/custom/widgets.js')}}"></script>
        <script src="{{ asset('themes/theme_back/assets/js/custom/apps/chat/chat.js')}}"></script>
        <script src="{{ asset('themes/theme_back/assets/js/custom/utilities/modals/create-project/type.js')}}"></script>
        <script src="{{ asset('themes/theme_back/assets/js/custom/utilities/modals/create-project/budget.js')}}"></script>
        <script src="{{ asset('themes/theme_back/assets/js/custom/utilities/modals/create-project/settings.js')}}"></script>
        <script src="{{ asset('themes/theme_back/assets/js/custom/utilities/modals/create-project/team.js')}}"></script>
        <script src="{{ asset('themes/theme_back/assets/js/custom/utilities/modals/create-project/targets.js')}}"></script>
        <script src="{{ asset('themes/theme_back/assets/js/custom/utilities/modals/create-project/files.js')}}"></script>
        <script src="{{ asset('themes/theme_back/assets/js/custom/utilities/modals/create-project/complete.js')}}"></script>
        <script src="{{ asset('themes/theme_back/assets/js/custom/utilities/modals/create-project/main.js')}}"></script>
        <script src="{{ asset('themes/theme_back/assets/js/custom/utilities/modals/upgrade-plan.js')}}"></script>
        <script src="{{ asset('themes/theme_back/assets/js/custom/utilities/modals/create-campaign.js')}}"></script>
        <script src="{{ asset('themes/theme_back/assets/js/custom/utilities/modals/create-app.js')}}"></script>
        <script src="{{ asset('themes/theme_back/assets/js/custom/utilities/modals/users-search.js')}}"></script>
        <script src="{{ asset('themes/theme_back/assets/js/print.min.js')}}"></script>
        <script src="{{ asset('themes/theme_back/assets/plugins/custom/ckeditor/ckeditor-classic.bundle.js') }}"></script>
        <script src="{{ asset('themes/theme_back/assets/plugins/custom/formrepeater/formrepeater.bundle.js') }}"></script>
        <script src=" {{asset('themes/theme_back/assets/plugins/custom/fslightbox/fslightbox.bundle.js')}}"></script>
        <script src="{{ asset('themes/theme_back/assets/plugins/custom/ckeditor/ckeditor-document.bundle.js') }}"></script>
        <script type="text/javascript" src="{{ asset('themes/theme_back/assets/plugins/tinymce/tinymce.min.js') }}"></script>
    

        <script>






            function getPrintedArea(newstr) {
                var logo = $('.logo-x').attr('src');
                var footer = $('.footer_print').html();

                {{-- return "<div class='main_content'><div class='print_logo' style='text-align:right'>" +
                        "<img alt='' src='" + logo + "'/>" +
                        "</div>" +
                        "<div class='container-table'>" + newstr + "</div>" +
                        "<div class='print_footer'>" + footer + "</div></div>"; --}}
                        return "<div class='main_content'>" +
                        "<div class='container-table'>" + newstr + "</div>" ;
            }


            function beforeprint() {
                $('a').hide();
                $('button').hide();
                $('.no-print').hide();
                $('.show-print').show();
                //    $('.table').removeAttr('id');
                {{-- $(".table td").css({
                    "border": "1px solid black",
                    "text-align": "center",
                    "font-size": "1.5rem",
                    "padding": "2%"
                });
                $(".table th").css({
                    "border": "1px solid black",
                    "text-align": "center",
                    "font-size": "1.5rem",
                    "padding": "2%"
                }); --}}



            }

            function afterprint() {
                $('a').show();
                $('button').show();
                $('.no-print').show();
                $('.table-pagination').show();

                $('.show-print').hide();
                {{-- $('.table').attr('id', 'kt_datatable2');
                $(".table td").css({
                    "border": "1px solid white",
                    "font-size": "1rem",
                    "padding": "0"
                });
                $(".table th").css({
                    "border": "1px solid white",
                    "font-size": "1rem",
                    "padding": "1%"
                });
 --}}


            }

            function printdiv(printpage, title) {
                var old = $('#' + printpage).html();

                //    $('.table').removeAttr('id');
                //    $('h3.card-label').css({'font-size': '25px', 'color': '#000'});
                //    $('.table').css({"background-color": "#000"});
                //    $(".table td").css({"border": "1px solid #a5a5a5", "text-align": "center", "font-size": "1.5rem", "padding": "1%"});
                //    $(".table th").css({"border": "1px solid #a5a5a5", "text-align": "center", "font-size": "1.5rem", "padding": "1%", "color": "#000", "font-weight": "800"});
                 beforeprint();
                var newstr = $('#' + printpage).html();
                newstr = getPrintedArea(newstr);
                $('#' + printpage).html(newstr);
                printJS({
                    printable: printpage,
                    type: "html",
                    css: [
                        "/themes/theme_back/assets/css/print.css",
                    ],
                    scanStyles: false
                });
                $('#' + printpage).html(old);

                //                $('body').html(getPrintedArea(newstr));
                //                window.print();
                //                $('body').html(old);
                //                document.title = oldTitle;
                    afterprint();
                return false;
            }
        </script>
        <!--end::Page Custom Javascript-->
        <!--end::Javascript-->
        <script>
        const tinymcyeditor = document.querySelector('.tinyMce4');

if(tinymcyeditor){
tinymce.init({

    selector: '.tinyMce4',
    theme: 'silver',
    plugins: 'print preview searchreplace autolink directionality visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists wordcount imagetools textpattern ',
    toolbar1: 'formatselect | bold italic strikethrough forecolor backcolor | link | alignleft aligncenter alignright alignjustify  | numlist bullist outdent indent | ltr rtl | removeformat | image code ',
    font_formats: "Roboto=Roboto; Amiri=Amiri; Andale Mono=andale mono,times; Arial=arial,helvetica,sans-serif; Arial Black=arial black,avant garde; Book Antiqua=book antiqua,palatino; Comic Sans MS=comic sans ms,sans-serif; Courier New=courier new,courier; Georgia=georgia,palatino; Helvetica=helvetica; Impact=impact,chicago; Symbol=symbol; Tahoma=tahoma,arial,helvetica,sans-serif; Terminal=terminal,monaco; Times New Roman=times new roman,times; Trebuchet MS=trebuchet ms,geneva; Verdana=verdana,geneva; Webdings=webdings; Wingdings=wingdings,zapf dingbats",
    content_style: "@import url('https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400;1,700&display=swap');",                
    image_advtab: true,
    relative_urls: false,
    remove_script_host: false,
    convert_urls: true,
    nowrap: true,
    nonbreaking_wrap: false,
    images_upload_url: "",

    images_upload_handler: function (blobInfo, success, failure) {
        var xhr, formData;

        xhr = new XMLHttpRequest();
        xhr.withCredentials = false;
        xhr.open('POST', "", {'_token': '<?php echo csrf_token() ?>'}, function (e){});
        xhr.onload = function () {
            var json;

            if (xhr.status != 200) {
                failure('HTTP Error: ' + xhr.status);
                return;
            }                 
            json = JSON.parse(xhr.responseText);

            if (!json || typeof json.location != 'string') {
                failure('Invalid JSON: ' + xhr.responseText);
                return;
            }
            success(json.location);
        };

        formData = new FormData();
        formData.append('file', blobInfo.blob(), blobInfo.filename());
        formData.append('_token', '<?php echo csrf_token() ?>');

        xhr.send(formData);
    },
});
}





        </script>


    </body>
    <!--end::Body-->

</html>