    </main>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // tampilkan nama file pada input file
    $('.custom-file-input').on('change', function () {
        $(this).next('.custom-file-label').text(this.files.length ? this.files[0].name : 'No file chosen');
    });
</script>
</body>
</html>
