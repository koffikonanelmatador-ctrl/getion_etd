#copie de l'image de  base php
FROM php:8.3-cli

#creation de notre dossiere sur le quel sera stoquer notre aplication sur docker
WORKDIR /APP

#copier tous le reste du code

COPY . .

#choisir le port sur le quelle vas s'executer notre aplication
EXPOSE 80


#ajout de la command qui vas nous permetre de lencer notre aplication
CMD ["php", "-S", "0.0.0.0:80", "-t", "/APP"]



 





