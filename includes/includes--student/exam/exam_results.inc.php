<div class="results-section">
    <div class="section-header">
        <?php echo $_SESSION['username'] ." ' S RESULTS :"; ?>
    </div>
    

    <div class="results-content">
        <?php include 'exam_results_content.inc.php'; ?>
    </div>
</div>
<style>
    .results-section {
        width: 80%;
        margin: 20px auto;
        padding: 15px;
        border: 2px solid #498588;
        border-radius: 10px;
        background-color: #f9f9f9;
    }

    .section-header {
        font-size: 24px;
        font-weight: bold;
        color: #498588;
        margin-bottom: 15px;
        text-align: center;
    }

    .results-content {
        font-size: 18px;
        color: #333;
    }
</style>




