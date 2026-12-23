    <script>
        document.querySelectorAll('input[name="trocar"]').forEach(radio => {
            radio.addEventListener('change', function(){
                const campoFoto = document.getElementById('campo-foto');
                if(this.value === 'não'){
                    campoFoto.style.display = 'none';
                }else{
                    campoFoto.style.display = 'block';
                }
                
            });
        });
    </script>
    
    </main>
</body>
</html>