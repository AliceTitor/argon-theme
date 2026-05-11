<?php
/*
Template Name: 站点收藏
*/
?>
<?php get_header(); ?>
<div class="page-information-card-container"></div>
<?php get_sidebar(); ?>
<div id="primary" class="content-area">
<main id="main" class="site-main" role="main">
<style>
.tool-collection { padding: 0 24px 24px; }
.tool-header { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-bottom: 20px; }
.tool-header h2 { font-size: 22px; margin: 0; }
.page-template-page_tool_collection .post-header,
article:has(.tool-header) > .post-header { display: none !important; }
.tool-search { position: relative; flex: 1; max-width: 320px; min-width: 200px; }
.tool-search input { width: 100%; padding: 8px 14px; border-radius: 20px; border: 1px solid rgba(128,128,128,.2); font-size: 13px; background: rgba(128,128,128,.04); outline: none; transition: .2s; }
.tool-search input:focus { border-color: var(--themecolor); box-shadow: 0 0 0 3px rgba(var(--themecolor-R),var(--themecolor-G),var(--themecolor-B),.1); }
.tool-search .clear-btn { position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer; display: none; font-size: 13px; color: #999; background: none; border: none; padding: 2px 6px; }
.tool-cat-tabs { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 24px; position: sticky; top: 0; /* z-index removed */
	/* was: z-index: 1 */ padding: 8px 0; }
.tool-cat-tabs a { padding: 5px 14px; border-radius: 16px; text-decoration: none; font-size: 13px; background: rgba(128,128,128,.07); color: inherit; transition: .2s; white-space: nowrap; }
.tool-cat-tabs a.active, .tool-cat-tabs a:hover { background: var(--themecolor); color: #fff; }
.tool-cat-tabs .count { font-size: 11px; opacity: .6; margin-left: 4px; }
.tool-group { margin-bottom: 8px; border: 1px solid rgba(128,128,128,.08); border-radius: 12px; overflow: hidden; transition: .2s; }
.tool-group:hover { border-color: rgba(128,128,128,.18); }
.tool-group.open { margin-bottom: 20px; }
.tool-group-header { display: flex; align-items: center; justify-content: space-between; padding: 12px 16px; cursor: pointer; user-select: none; transition: .2s; }
.tool-group-header:hover { background: rgba(128,128,128,.04); }
.tool-group-header h3 { font-size: 15px; margin: 0; padding: 0; border: none; display: flex; align-items: center; gap: 8px; }
.tool-group-header .group-count { font-size: 12px; font-weight: 400; color: #999; }
.toggle-icon { font-size: 14px; color: #999; transition: transform .25s ease; }
.tool-group.open .toggle-icon { transform: rotate(180deg); }
.tool-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 6px; padding: 0 16px 16px; }
.tool-group:not(.open) .tool-grid { display: none; }
.tool-item { display: flex; align-items: center; gap: 10px; padding: 8px 12px; border-radius: 8px; border: 1px solid rgba(128,128,128,.06); transition: .15s; }
.tool-item:hover { border-color: rgba(128,128,128,.15); background: rgba(128,128,128,.03); }
.tool-item .tool-icon { width: 28px; height: 28px; border-radius: 6px; background: rgba(128,128,128,.06); display: flex; align-items: center; justify-content: center; font-size: 13px; flex-shrink: 0; }
.tool-item .tool-info { min-width: 0; flex: 1; }
.tool-item .tool-name { font-size: 15px; font-weight: 600; line-height: 1.4; }
.tool-item .tool-name a { text-decoration: none; }
.tool-item .tool-name a:hover { text-decoration: underline; }
.tool-item .tool-desc { font-size: 13px; margin-top: 1px; line-height: 1.3; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; }
.tool-item .tool-author { font-size: 11px; margin-top: 1px; }
.tool-actions { display: flex; gap: 4px; flex-shrink: 0; opacity: 0; transition: .15s; }
.tool-item:hover .tool-actions { opacity: 1; }
.tool-actions button { border: none; background: none; cursor: pointer; font-size: 12px; padding: 3px 6px; border-radius: 4px; color: #999; transition: .15s; }
.tool-actions .btn-edit:hover { color: var(--themecolor); background: rgba(128,128,128,.08); }
.tool-actions .btn-delete:hover { color: #e74c3c; background: rgba(231,76,60,.08); }
.tool-confirm-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.4); z-index: 999; align-items: center; justify-content: center; }
.tool-confirm-overlay.show { display: flex; }
.tool-confirm-box { background: #fff; border-radius: 12px; padding: 24px; max-width: 360px; width: 90%; text-align: center; }
.tool-confirm-box p { font-size: 14px; margin-bottom: 16px; color: #333; }
.tool-confirm-box .btn-confirm, .tool-confirm-box .btn-cancel { border: none; padding: 8px 20px; border-radius: 8px; font-size: 13px; cursor: pointer; margin: 0 6px; }
.tool-confirm-box .btn-confirm { background: #e74c3c; color: #fff; }
.tool-confirm-box .btn-cancel { background: rgba(128,128,128,.1); color: #666; }
.tool-form { margin-top: 24px; padding: 24px; border-radius: 12px; background: rgba(128,128,128,.04); border: 1px solid rgba(128,128,128,.1); }
.tool-form h3 { font-size: 17px; margin-bottom: 16px; }
.tool-form .form-row { margin-bottom: 12px; }
.tool-form label { display: block; font-size: 13px; margin-bottom: 4px; font-weight: 600; }
.tool-form input, .tool-form select, .tool-form textarea { width: 100%; padding: 8px 12px; border-radius: 8px; border: 1px solid rgba(128,128,128,.2); font-size: 13px; background: rgba(255,255,255,.8); outline: none; transition: .2s; }
.tool-form input:focus, .tool-form select:focus, .tool-form textarea:focus { border-color: var(--themecolor); box-shadow: 0 0 0 3px rgba(var(--themecolor-R),var(--themecolor-G),var(--themecolor-B),.1); }
.tool-form textarea { min-height: 70px; resize: vertical; }
.tool-form .form-inline { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
.tool-form .btn-wrap { display: flex; justify-content: flex-end; gap: 8px; margin-top: 4px; }
.tool-form .btn-submit { padding: 9px 24px; border-radius: 8px; border: none; background: var(--themecolor); color: #fff; font-size: 14px; cursor: pointer; transition: .2s; }
.tool-form .btn-submit:hover { opacity: .85; }
.tool-msg { padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; }
.tool-msg.success { background: #d4edda; color: #155724; }
.tool-msg.info { background: #cce5ff; color: #004085; }
.tool-login-msg { text-align: center; color: #888; font-size: 14px; padding: 30px; }
.tool-login-msg a { color: var(--themecolor); }
.tool-empty { text-align: center; color: #999; font-size: 14px; padding: 40px 0; }
.tool-item.hidden { display: none; }
@media (max-width: 800px) {
  .tool-grid { grid-template-columns: 1fr; }
  .tool-collection { padding: 0 16px 16px; }
  .tool-header { flex-direction: column; align-items: stretch; }
  .tool-search { max-width: 100%; }
  .tool-form .form-inline { grid-template-columns: 1fr; }
  .tool-cat-tabs a { padding: 4px 10px; font-size: 12px; }
  .tool-actions { opacity: 1; }
}
@media (max-width: 480px) {
  .tool-item { padding: 6px 10px; }
}
</style>

<?php while ( have_posts() ) : the_post(); ?>
<article class="post post-full card bg-white shadow-sm border-0" id="post-<?php the_ID(); ?>">
  <header class="post-header text-center">
    <a class="post-title" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
  </header>
  <div class="post-content" id="post_content">
<?php
if (isset($_GET['added'])) echo '<div class="tool-msg success">✅ 链接已成功添加！</div>';
if (isset($_GET['updated'])) echo '<div class="tool-msg success">✅ 链接已更新！</div>';
if (isset($_GET['deleted'])) echo '<div class="tool-msg info">🗑️ 链接已删除</div>';

$categories = get_terms(['taxonomy' => 'link_category', 'hide_empty' => false, 'orderby' => 'name', 'order' => 'ASC']);
$active_cat = isset($_GET['cat']) ? intval($_GET['cat']) : 0;
$all_links = get_posts(['post_type' => 'tool_link', 'posts_per_page' => -1, 'post_status' => 'publish']);
$cat_counts = [];
foreach ($all_links as $p) {
  $terms = wp_get_post_terms($p->ID, 'link_category');
  $cid = !empty($terms) ? $terms[0]->term_id : 0;
  $cat_counts[$cid] = ($cat_counts[$cid] ?? 0) + 1;
}
$user_id = get_current_user_id();
?>
    <div class="tool-header">
      <h2>🔗 站点收藏</h2>
      <div class="tool-search">
        <input type="text" id="toolSearch" placeholder="搜索链接…" oninput="filterLinks(this.value)">
        <button class="clear-btn" id="searchClear" onclick="document.getElementById('toolSearch').value='';filterLinks('');this.style.display='none'">✕</button>
      </div>
    </div>
    <div class="tool-cat-tabs">
      <a href="javascript:;" onclick="switchCat(0)" class="<?php echo $active_cat == 0 ? 'active' : ''; ?>">全部 <span class="count"><?php echo count($all_links); ?></span></a>
      <?php foreach ($categories as $cat): ?>
        <a href="javascript:;" onclick="switchCat(<?php echo $cat->term_id; ?>)" class="<?php echo $active_cat == $cat->term_id ? 'active' : ''; ?>"><?php echo esc_html($cat->name); ?> <span class="count"><?php echo intval($cat_counts[$cat->term_id] ?? 0); ?></span></a>
      <?php endforeach; ?>
    </div>

<?php if ($active_cat > 0):
  $links = get_posts(['post_type' => 'tool_link', 'posts_per_page' => -1, 'post_status' => 'publish', 'tax_query' => [['taxonomy' => 'link_category', 'field' => 'term_id', 'terms' => $active_cat]]]);
  if (!empty($links)): ?>
    <div class="tool-grid" data-single="1">
    <?php foreach ($links as $p):
      $url = get_post_meta($p->ID, '_tool_link_url', true);
      $can = ($p->post_author == $user_id) || current_user_can('administrator');
      $del_nonce = wp_create_nonce('delete_tool_link_' . $p->ID);
    ?>
      <div class="tool-item" data-id="<?php echo $p->ID; ?>" data-title="<?php echo esc_attr($p->post_title); ?>" data-url="<?php echo esc_attr($url); ?>" data-desc="<?php echo esc_attr($p->post_content); ?>" data-cat="<?php echo implode(',', wp_get_post_terms($p->ID, 'link_category', ['fields' => 'ids'])); ?>" data-nonce="<?php echo $del_nonce; ?>" data-editnonce="<?php echo wp_create_nonce("edit_tool_link_" . $p->ID); ?>">
        <div class="tool-icon">🔗</div>
        <div class="tool-info">
          <div class="tool-name"><a href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener"><?php echo esc_html($p->post_title); ?></a></div>
          <?php if (!empty($p->post_content)): ?><div class="tool-desc"><?php echo esc_html($p->post_content); ?></div><?php endif; ?>
          <div class="tool-author"><?php echo get_the_author_meta('display_name', $p->post_author); ?> · <?php echo get_the_time('Y-m-d', $p); ?></div>
        </div>
        <?php if ($can): ?>
        <div class="tool-actions">
          <button class="btn-edit" onclick="editLink(this)" title="编辑">✏️</button>
          <button class="btn-delete" onclick="confirmDelete(this)" title="删除">🗑️</button>
        </div>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
    </div>
  <?php else: ?><div class="tool-empty">暂无链接</div><?php endif; ?>

<?php else:
  $grouped = [];
  foreach ($all_links as $p) {
    $terms = wp_get_post_terms($p->ID, 'link_category');
    $cat_name = !empty($terms) ? $terms[0]->name : '未分类';
    $cat_id = !empty($terms) ? $terms[0]->term_id : 0;
    $grouped[$cat_id]['name'] = $cat_name;
    $grouped[$cat_id]['posts'][] = $p;
  }
  foreach ($grouped as $gid => $group):
?>
    <div class="tool-group">
      <div class="tool-group-header" onclick="toggleGroup(this)">
        <h3><?php echo esc_html($group['name'] ?: '未分类'); ?> <span class="group-count"><?php echo count($group['posts']); ?></span></h3>
        <span class="toggle-icon">▾</span>
      </div>
      <div class="tool-grid">
      <?php foreach ($group['posts'] as $p):
        $url = get_post_meta($p->ID, '_tool_link_url', true);
        $can = ($p->post_author == $user_id) || current_user_can('administrator');
        $del_nonce = wp_create_nonce('delete_tool_link_' . $p->ID);
      ?>
        <div class="tool-item" data-id="<?php echo $p->ID; ?>" data-title="<?php echo esc_attr($p->post_title); ?>" data-url="<?php echo esc_attr($url); ?>" data-desc="<?php echo esc_attr($p->post_content); ?>" data-cat="<?php echo implode(',', wp_get_post_terms($p->ID, 'link_category', ['fields' => 'ids'])); ?>" data-nonce="<?php echo $del_nonce; ?>" data-editnonce="<?php echo wp_create_nonce("edit_tool_link_" . $p->ID); ?>">
          <div class="tool-icon">🔗</div>
          <div class="tool-info">
            <div class="tool-name"><a href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener"><?php echo esc_html($p->post_title); ?></a></div>
            <?php if (!empty($p->post_content)): ?><div class="tool-desc"><?php echo esc_html($p->post_content); ?></div><?php endif; ?>
            <div class="tool-author"><?php echo get_the_author_meta('display_name', $p->post_author); ?> · <?php echo get_the_time('Y-m-d', $p); ?></div>
          </div>
          <?php if ($can): ?>
          <div class="tool-actions">
            <button class="btn-edit" onclick="editLink(this)" title="编辑">✏️</button>
            <button class="btn-delete" onclick="confirmDelete(this)" title="删除">🗑️</button>
          </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
      </div>
    </div>
  <?php endforeach; ?>
<?php endif; ?>

<?php if (is_user_logged_in()): ?>
    <div class="tool-form" id="toolForm">
      <h3 id="formTitle">✏️ 添加新链接</h3>
      <form method="post" action="<?php echo admin_url('admin-post.php'); ?>" id="linkForm">
        <input type="hidden" name="action" id="formAction" value="add_tool_link">
        <input type="hidden" name="link_id" id="formLinkId" value="">
        <?php wp_nonce_field('add_tool_link'); ?>
        <div class="form-inline">
          <div class="form-row"><label for="link_title">网站名称 *</label><input type="text" name="link_title" id="link_title" required placeholder="例如：Notion"></div>
          <div class="form-row"><label for="link_url">网址 *</label><input type="url" name="link_url" id="link_url" required placeholder="https://..."></div>
        </div>
        <div class="form-inline">
          <div class="form-row"><label for="link_cat">分类 *</label>
            <select name="link_cat" id="link_cat" required>
              <option value="">选择分类…</option>
              <?php foreach ($categories as $cat): ?><option value="<?php echo $cat->term_id; ?>"><?php echo esc_html($cat->name); ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="form-row"><label for="link_desc">简介</label><input type="text" name="link_desc" id="link_desc" placeholder="一句话介绍"></div>
        </div>
        <div class="btn-wrap">
          <button type="button" class="btn-submit" id="btnCancel" style="background:#999;display:none;" onclick="cancelEdit()">取消</button>
          <button type="submit" class="btn-submit" id="btnSubmit">添加链接</button>
        </div>
      </form>
    </div>
<?php else: ?>
    <div class="tool-login-msg"><a href="<?php echo wp_login_url(get_permalink()); ?>">登录</a> 后即可添加工具链接。</div>
<?php endif; ?>
  </div>
</article>
<?php endwhile; ?>

<div class="tool-confirm-overlay" id="confirmOverlay">
  <div class="tool-confirm-box">
    <p id="confirmText">确定要删除这个链接吗？</p>
    <form method="post" action="<?php echo admin_url('admin-post.php'); ?>" id="deleteForm">
      <input type="hidden" name="action" value="delete_tool_link">
      <input type="hidden" name="link_id" id="deleteLinkId" value="">
      <input type="hidden" name="_wpnonce" id="deleteNonce" value="">
      <button type="button" class="btn-cancel" onclick="closeConfirm()">取消</button>
      <button type="submit" class="btn-confirm">删除</button>
    </form>
  </div>
</div>

<script>
function switchCat(cid){var url=new URL(window.location.href);if(cid>0){url.searchParams.set("cat",cid)}else{url.searchParams.delete("cat")}url.searchParams.set("_",Date.now());window.location.href=url.toString()}
function toggleGroup(h){var gs=document.querySelectorAll('.tool-group');gs.forEach(function(g){if(g!==h.parentElement)g.classList.remove('open')});h.parentElement.classList.toggle('open')}
function filterLinks(v){var q=v.toLowerCase().trim();document.getElementById('searchClear').style.display=q!==''?'block':'none';var items=document.querySelectorAll('.tool-item');var groups=document.querySelectorAll('.tool-group');var hv={};items.forEach(function(i){if(q===''||i.textContent.toLowerCase().indexOf(q)>-1){i.classList.remove('hidden');var g=i.closest('.tool-grid');if(g){if(g.getAttribute('data-category'))hv[g.getAttribute('data-category')]=true}}else i.classList.add('hidden')});groups.forEach(function(g){if(q===''){g.style.display='';return}var grid=g.querySelector('.tool-grid');if(grid&&grid.getAttribute('data-category')){var c=grid.getAttribute('data-category');if(!hv[c])g.style.display='none';else{g.style.display='';g.classList.add('open')}}else{g.style.display='';var has=g.querySelector('.tool-item:not(.hidden)');if(has)g.classList.add('open')}})}
function editLink(b){var i=b.closest('.tool-item');document.getElementById('formTitle').textContent='✏️ 编辑链接';document.getElementById('formAction').value='edit_tool_link';document.getElementById('formLinkId').value=i.getAttribute('data-id');document.getElementById('link_title').value=i.getAttribute('data-title');document.getElementById('link_url').value=i.getAttribute('data-url');document.getElementById('link_desc').value=i.getAttribute('data-desc');document.getElementById('link_cat').value=i.getAttribute('data-cat');document.getElementById('btnSubmit').textContent='更新链接';document.getElementById('btnCancel').style.display='inline-block';window.scrollTo({top:document.getElementById('toolForm').offsetTop-100,behavior:'smooth'})}
function cancelEdit(){document.getElementById('formTitle').textContent='✏️ 添加新链接';document.getElementById('formAction').value='add_tool_link';document.getElementById('formLinkId').value='';document.getElementById('link_title').value='';document.getElementById('link_url').value='';document.getElementById('link_desc').value='';document.getElementById('link_cat').value='';document.getElementById('btnSubmit').textContent='添加链接';document.getElementById('btnCancel').style.display='none'}
function confirmDelete(b){var i=b.closest('.tool-item');document.getElementById('confirmText').textContent='确定要删除「'+i.getAttribute('data-title')+'」吗？';document.getElementById('deleteLinkId').value=i.getAttribute('data-id');document.getElementById('deleteNonce').value=i.getAttribute('data-nonce');document.getElementById('confirmOverlay').classList.add('show')}
function closeConfirm(){document.getElementById('confirmOverlay').classList.remove('show')}
</script>

<?php get_footer(); 