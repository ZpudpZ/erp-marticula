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

        stage('Validacion de codigo (Testing)') {
            steps {
                echo "Preparando entorno de prueba"
                sh 'cp .env.example .env'
                sh 'php artisan key:generate'

                echo "Verificando integridad de codigo"
                sh 'php artisan route:list > /dev/null'

                echo "Pruebas Automatizadas (Testing)"
                sh 'DB_CONNECTION=sqlite DB_DATABASE=:memory: php artisan test'
                echo "El codigo ha pasado la prueba de integridad"
            }
        }

        stage('Empaquetar para Produccion') {
            steps {
                echo "Creando archivo comprimido para enviar al servidor"
                sh 'tar -czf erp-build.tar.gz app bootstrap config database public resources routes storage vendor package.json composer.json artisan'
                echo "Construccion finalizada, el paquete erp-build.tar.gz esta listo para el despliegue."
            }
        }

        stage('Desplegar en AWS EC2') {
            steps {
                sshagent(['aws-ec2-key']) {
                    sh '''
                        #Desactivamos la confirmación de huella para que no se quede pausado
                        export SSH_OPTIONS="-o StrictHostKeyChecking=no"

                        echo "Enviando paquete a AWS..."
                        scp $SSH_OPTIONS erp-build.tar.gz ubuntu@3.23.17.120:/var/www/erp-unap/

                        echo "Ejecutando comandos de instalación en AWS..."
                        ssh $SSH_OPTIONS ubuntu@3.23.17.120 "
                            cd /var/www/erp-unap

                            tar -xzf erp-build.tar.gz
                            rm erp-build.tar.gz

                            #Permisos de seguridad críticos
                            sudo chown -R ubuntu:www-data storage bootstrap/cache
                            sudo chmod -R 775 storage bootstrap/cache

                            php artisan optimize:clear
                            php artisan migrate --force
                        "
                        echo "Despliege Exitoso."
                    '''
                }
            }
        }
    }
}
