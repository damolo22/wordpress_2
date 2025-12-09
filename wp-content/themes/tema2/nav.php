<nav class="navbar navbar-custom navbar-fixed-top navbar-transparent" role="navigation">
  <div class="container">
    <div class="navbar-header">
      <button class="navbar-toggle" type="button" data-toggle="collapse" data-target="#custom-collapse">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>
      <a class="navbar-brand" href="index.html">Titan</a>
    </div>
    <div class="collapse navbar-collapse" id="custom-collapse">
      <ul class="nav navbar-nav navbar-right">
        <li><a href="<?php echo home_url();?>">Home</a></li>
        <li><a href="<?php echo get_permalink( get_page_by_title( 'Projects' ) ); ?>">Projects</a></li>
        <li><a href="<?php echo get_permalink( get_page_by_title( 'Blog' ) ); ?>">Blog</a></li>
        <li><a href="<?php echo get_permalink( get_page_by_title( 'Contact' ) ); ?>">Contact</a></li>
        <li><a href="<?php echo get_permalink( get_page_by_title( 'Archives' ) ); ?>">Archives</a></li>
      </ul>
    </div>
  </div>
</nav>