<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Markdown Web Page</title>
    <!-- Github Markdown CSS for styling -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/github-markdown-css/5.2.0/github-markdown-light.min.css">
    <style>
        body {
            box-sizing: border-box;
            min-width: 200px;
            max-width: 980px;
            margin: 0 auto;
            padding: 45px;
        }
        @media (max-width: 767px) {
            body {
                padding: 15px;
            }
        }
    </style>
</head>
<body class="markdown-body">

<?php
// Simple router logic
$page = $_GET['page'] ?? 'home';
$filename = basename($page) . '.md';
$filepath = __DIR__ . '/' . $filename;

if (file_exists($filepath)) {
    $content = file_get_contents($filepath);
} else {
    $content = "# 404 Not Found\n\nThe file '$filename' does not exist.";
}
?>

<!-- Hidden raw content -->
<div id="raw-content" style="display:none;"><?php echo htmlspecialchars($content); ?></div>

<!-- Rendered content container -->
<div id="content"></div>

<!-- Marked.js library -->
<script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
<!-- Mermaid.js library -->
<script type="module">
    import mermaid from 'https://cdn.jsdelivr.net/npm/mermaid@10/dist/mermaid.esm.min.mjs';
    mermaid.initialize({ startOnLoad: true });
</script>

<script>
    // Get raw markdown content
    const rawContent = document.getElementById('raw-content').textContent;
    
    // Parse and render
    document.getElementById('content').innerHTML = marked.parse(rawContent);
    
    // Mermaid render hook (if markdown contained mermaid code blocks)
    // marked.js renders code blocks as <pre><code>...</code></pre>
    // We need to transform ```mermaid blocks into specific div structure usually
    // But simplified approach:
    // If user writes ```mermaid, marked renders it as <pre><code class="language-mermaid">
    // We can swap that to <div class="mermaid"> to let mermaid.js handle it
    
    const mermaidBlocks = document.querySelectorAll('code.language-mermaid');
    mermaidBlocks.forEach(block => {
        const div = document.createElement('div');
        div.className = 'mermaid';
        div.textContent = block.textContent;
        const pre = block.parentElement;
        pre.replaceWith(div);
    });
</script>

</body>
</html>
