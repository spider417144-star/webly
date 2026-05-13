<?php include'header.php';?>
<?php
$title=$_REQUEST['metatitle'];
$row=mysqli_query($con, "select * from blog where metatitle='$title'");
$sql=mysqli_fetch_array($row);
?>
<div class="row page">
		<img src="<?php echo $urlset;?>admin/galleryphoto/<?php echo $sql['image'];?>" style="height: 200px;width: 100%;">
		<div class="container clear-padding text-center flight-title">
			<h3 style="margin-top: -10%;font-weight: bold;"><?php echo $sql['naam'];?></h3>
		</div>
<div class="row" style="background:#fff;">
		<div class="container clear-padding">
			<div>
				<div class="col-md-8 col-sm-8">
					<div class="single-post-wrapper">
						<div class="blog-title">
							<h3><?php echo $sql['naam'];?></h3>
							<p><i class="fa fa-user"></i><a href="#"><?php echo $sql['date'];?></a>
							</p>
						</div>
						<div class="main-content">
							<img src="<?php echo $urlset;?>admin/galleryphoto/<?php echo $sql['image'];?>" alt="cruise">
							<p><?php echo $sql['description'];?></p>
						
							<div class="social-share text-center">
								<p>
									Share this post: 
									<a href="#"><i class="fa fa-facebook"></i></a>
									<a href="#"><i class="fa fa-twitter"></i></a>
									<a href="#"><i class="fa fa-pinterest"></i></a>
									<a href="#"><i class="fa fa-google-plus"></i></a>
									<a href="#"><i class="fa fa-rss"></i></a>
								</p>
							</div>
							
							<div class="clearfix"></div>
							<div id="disqus_thread"></div>
<script>
/**
* RECOMMENDED CONFIGURATION VARIABLES: EDIT AND UNCOMMENT THE SECTION BELOW TO INSERT DYNAMIC VALUES FROM YOUR PLATFORM OR CMS.
* LEARN WHY DEFINING THESE VARIABLES IS IMPORTANT: https://disqus.com/admin/universalcode/#configuration-variables
*/
/*
var disqus_config = function () {
this.page.url = PAGE_URL; // Replace PAGE_URL with your page's canonical URL variable
this.page.identifier = PAGE_IDENTIFIER; // Replace PAGE_IDENTIFIER with your page's unique identifier variable
};
*/
(function() { // DON'T EDIT BELOW THIS LINE
var d = document, s = d.createElement('script');

s.src = '//rajasthanvacation.disqus.com/embed.js';

s.setAttribute('data-timestamp', +new Date());
(d.head || d.body).appendChild(s);
})();
</script>
<noscript>Please enable JavaScript to view the <a href="https://disqus.com/?ref_noscript" rel="nofollow">comments powered by Disqus.</a></noscript>
<script id="dsq-count-scr" src="//rajasthanvacation.disqus.com/count.js" async></script>
							
						</div>
					</div>
				</div>
				<div class="col-md-4 col-sm-4 booking-sidebar">
					<div class="sidebar-search">
						<form >
							<div class="input-group">
								<input class="form-control" type="text" placeholder="Search Blog">
								<span class="input-group-addon"><i class="fa fa-search fa-fw"></i></span>
							</div>
						</form>
					</div>
					<div class="sidebar-item recent-post">
						<h4><i class="fa fa-clock-o"></i>Blogs</h4>
						<div class="sidebar-body">
							
								<?php
			$row1=mysqli_query($con, "select * from  blog");
            while($sql1=mysqli_fetch_array($row1))
			{
?>
							<div class="clearfix"></div>
							<div class="wrapper">
								<div class="col-md-3 col-sm-3 col-xs-3 clear-padding">
									<img src="<?php echo $urlset;?>admin/galleryphoto/<?php echo $sql1['image'];?>" alt="cruise">
								</div>
								<div class="col-md-9 col-sm-9 col-xs-9">
									<a href="<?php echo $urlset;?>blog.php?metatitle=<?php echo $sql1['metatitle'];?>"><?php echo $sql1['naam'];?></a>
								</div>
							</div>
							<?php }?>
							
							
						</div>
					</div>
					
				</div>
			</div>
		</div>
	</div>

<?php include'footer.php';?>