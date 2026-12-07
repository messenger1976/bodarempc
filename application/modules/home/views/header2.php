<?php
if ($this->uri->uri_string() == '') {
    $home = true;
} else {
    $home = false;
}
?>


<?php 

    //$query = $this->db->get('websitebasic');
    //foreach ($query->result() as $basic): 
    foreach ($basicinfo as $basic)
?>

<!DOCTYPE html>
<html lang="en-PH">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <?php
        $seo = seo_resolve(isset($seo) ? $seo : array(), $basic);
        seo_render_head($seo);
    ?>

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600&family=Rubik:wght@500;600;700&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="<?php echo base_url(); ?>themes/bodare/website/assets/lib/animate/animate.min.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>themes/bodare/website/assets/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="<?php echo base_url(); ?>themes/bodare/website/assets/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="<?php echo base_url(); ?>themes/bodare/website/assets/css/style.css?v=20260307a" rel="stylesheet">
    
    <style>
        :root {
            --primary: <?php echo !empty($basic->color) ? $basic->color : '#198754'; ?>;
        }

        .btn-primary,
        .btn-outline-primary:hover,
        .navbar .navbar-brand,
        .topbar-right,
        .navbar .navbar-nav .nav-link:hover,
        .navbar .navbar-nav .nav-link.active {
            background-color: var(--primary) !important;
        }

        .btn-primary {
            border-color: var(--primary) !important;
        }

        .navbar .navbar-nav .nav-link:hover,
        .navbar .navbar-nav .nav-link.active {
            color: #ffffff !important;
        }

        .site-topbar .topbar-social .btn-link:hover,
        .text-primary {
            color: var(--primary) !important;
        }
    </style>
    <?php adsense_render_head(); ?>
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;"></div>
    </div>
    <!-- Spinner End -->

    <header class="site-header">
        <!-- Topbar Start -->
        <div class="container-fluid site-topbar px-0">
            <div class="topbar-inner">
                <div class="topbar-social">
                    <span class="d-none d-sm-inline">Follow Us:</span>
                    <?php if (!empty(getBasic()->facebook)) { ?>
                    <a class="btn btn-link text-light" href="<?php echo getBasic()->facebook; ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <?php } ?>
                    <?php if (!empty(getBasic()->twitter)) { ?>
                    <a class="btn btn-link text-light" href="<?php echo getBasic()->twitter; ?>" target="_blank" rel="noopener noreferrer" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <?php } ?>
                    <?php if (!empty(getBasic()->linkedin)) { ?>
                    <a class="btn btn-link text-light" href="<?php echo getBasic()->linkedin; ?>" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    <?php } ?>
                    <?php if (!empty(getBasic()->youtube)) { ?>
                    <a class="btn btn-link text-light" href="<?php echo getBasic()->youtube; ?>" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    <?php } ?>
                </div>
                <div class="topbar-right">
                    <span><i class="fa fa-phone-alt" aria-hidden="true"></i><span class="d-none d-sm-inline">Call Us: </span>0915-192-9565</span>
                </div>
            </div>
        </div>
        <!-- Topbar End -->

        <!-- Navbar Start -->
        <nav class="navbar navbar-expand-xl navbar-light sticky-top">
            <a href="<?php echo base_url(); ?>" class="navbar-brand">
                <img
                    class="brand-logo"
                    src="<?php echo base_url(); ?>images/website/<?php echo $basic->logo; ?>"
                    alt="<?php echo htmlspecialchars($basic->title, ENT_QUOTES, 'UTF-8'); ?>"
                >
                <h1 class="brand-title"><?php echo htmlspecialchars($basic->title, ENT_QUOTES, 'UTF-8'); ?></h1>
            </a>
            <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-lg-auto">

                    <?php 
                                
                                $this->db->where('menuparentid', " ");
                                $this->db->where('active', "1");
                                $this->db->order_by('serialid', "asc");
                                $parentmenu = $query = $this->db->get('menu');
                                $parentmenu->result();
                                
                                // Normalize the current path so it can be compared against menu links.
                                $current_uri = trim($this->uri->uri_string(), '/');
                                $current_page_id = $this->uri->segment(3);
            
                                foreach ($parentmenu->result() as $row) { 
                                    $this->db->where('serialid', $row->menuid);
                                    $this->db->order_by('subserialid', "asc");
                                    $cmquery = $this->db->get('menu');
                                    
                                    // Determine if this menu item is active.
                                    $is_active = false;
                                    $menu_path = '';

                                    if (!empty($row->menupageid)) {
                                        $menu_path = 'home/page/' . $row->menupageid;
                                        $is_active = ($current_uri === $menu_path) || ((string) $current_page_id === (string) $row->menupageid);
                                    } elseif (!empty($row->menulink)) {
                                        $parsed_menu_path = parse_url($row->menulink, PHP_URL_PATH);

                                        if ($parsed_menu_path !== null && $parsed_menu_path !== false) {
                                            $menu_path = trim($parsed_menu_path, '/');
                                        }

                                        if ($menu_path === '') {
                                            $is_active = ($current_uri === '') || ($current_uri === 'home');
                                        } else {
                                            $is_active = ($current_uri === $menu_path);
                                        }
                                    }
                                ?>
                                 <?php 
                                            if($cmquery->num_rows() > 0){ ?>
                                            <div class="nav-item dropdown">
                                            <a href="<?php echo $row->menupageid?base_url('home/page'). "/". $row->menupageid:$row->menulink;?>" class="nav-link dropdown-toggle <?php echo $is_active ? 'active' : ''; ?>" data-bs-toggle="dropdown"><?php echo $row->menuname;?></a>
                                            <div class="dropdown-menu bg-light m-0">
                                                <?php foreach ($cmquery->result() as $cm) { ?>
                                                    <a href="<?php echo $cm->menulink;?>" class="dropdown-item"><?php echo $cm->menuname;?></a>
                                                <?php }?>
                                            </div>
                                            </div>
                                        <?php }else{ ?>

                                    <a class="nav-item nav-link <?php echo $is_active ? 'active' : ''; ?>" href="
                                    <?php 
                                        if($row->menupageid)
                                        {
                                            echo base_url('home/page'). "/". $row->menupageid;
                                        }else{
                                            echo $row->menulink;
                                        } ?>"><?php echo $row->menuname;?></a>

                                       
                                       
                                <?php }
                                } ?>  


                    <!--<a href="index.html" class="nav-item nav-link active">Home</a>
                    <a href="about.html" class="nav-item nav-link">About</a>
                    <a href="service.html" class="nav-item nav-link">Services</a>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Pages</a>
                        <div class="dropdown-menu bg-light m-0">
                            <a href="project.html" class="dropdown-item">Projects</a>
                            <a href="feature.html" class="dropdown-item">Features</a>
                            <a href="team.html" class="dropdown-item">Our Team</a>
                            <a href="testimonial.html" class="dropdown-item">Testimonial</a>
                            <a href="404.html" class="dropdown-item">404 Page</a>
                        </div>
                    </div>
                    <a href="contact.html" class="nav-item nav-link">Contact</a>-->
                </div>
                <a href="<?php echo base_url();?>home/contact" class="btn btn-primary px-3 navbar-cta">Contact Us</a>
            </div>
        </nav>
        <!-- Navbar End -->
    </header>

<?php //endforeach;?>
