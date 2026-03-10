pipeline {
    agent {
        docker {
            image 'lorisleiva/laravel-docker:8.4'
            args '-u root:root'
        }
    }

    stages {
        stage('Descargar Codigo') {
            steps {
                checkout scm
                echo "Codido descargado de Gitea"
            }
        }

        stage('Instalar dependencias') {
            steps {
                echo "Ejecutando Composer"
                sh 'composer install --no-interaction --prefer-dist --optimize-autoloader'
            }
        }

        stage('Compilar Frontend') {
            steps {
                echo "Instalando dependencias de Node"
                sh 'npm install --legacy-peer-deps'
                echo "Compilando assets con Vite"
                sh 'npm run build'
            }
        }

        stage('Empaquetar para Produccion') {
            steps {
                echo "Creando archivo comprimido para enviar al servidor"
                sh 'tar -czf erp-build.tar.gz app bootstrap config database public resources routes storage vendor package.json composer.json'
                echo "Construccion finalizada, el paquete erp-build.tar.gz esta listo para el despliegue."
            }
        }
    }
}
