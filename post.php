<?php
    include_once("templates/header.php");

    if(isset($_GET['id'])){
        $postId =  $_GET['id'];
        $currentPost;

        foreach($posts as $post){
            if($post['id'] == $postId){
                $currentPost = $post;
            }
        }
    }
?>
<main id="post-container">
    <div class="content-container">
        <h1 id="main-title"><?= $currentPost['title'] ?></h1>
        <p id="post-description"><?= $currentPost['description'] ?></p>
        <div class="img-container">
            <img src="<?= $BASE_URL ?>/img/<?= $currentPost['img'] ?>" alt="<?= $currentPost['title'] ?>">
        </div>
        <p class="post-content">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Maiores cum exercitationem et in facilis, a ad odit iure pariatur autem eius adipisci veritatis quaerat repudiandae animi dignissimos alias eos nihil!
        Sequi earum vel molestias sed omnis, voluptatum voluptatibus ipsa optio repellat eaque voluptatem nihil quibusdam veniam exercitationem aperiam et veritatis rerum velit minima molestiae! Quaerat autem excepturi soluta facilis unde?
        Natus, qui cumque similique expedita exercitationem corporis nobis sint eum at maxime dicta sapiente rem sequi reprehenderit in fugit fugiat vero repellendus culpa aspernatur. Ducimus assumenda doloremque in? Ullam, error.
        Laborum, illum obcaecati reiciendis veritatis hic asperiores sequi molestias alias est fuga! Alias minima eligendi, architecto expedita libero laborum laudantium earum illo ex cumque quae, recusandae deserunt officia sint unde.
        Eius in accusantium dicta saepe doloremque pariatur consequatur, quo et quam, maxime aliquid ad voluptatibus laudantium nam alias numquam soluta eaque eveniet corporis? Odit exercitationem minus corporis itaque sapiente autem.
        </p>
    </div>
    <aside id="nav-container">
        <h3 id="tags-title">Tags</h3>
        <ul class="tag-list">
            <?php foreach($currentPost['tags'] as $tag){ ?>
                <li><a href="#"><?= $tag ?></a></li>
            <?php } ?>
        </ul>
        <h3 id="categories-title">Categorias</h3>
        <ul class="categories-list">
            <?php foreach($categories as $category){ ?>
                <li><a href="#"><?= $category ?></a></li>
            <?php } ?>
        </ul>
    </aside>
</main>
<?php
    include_once("templates/footer.php");
?>