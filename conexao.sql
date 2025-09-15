CREATE TABLE Usuarios (
    idUsuarios INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(45),
    senha VARCHAR(45),
    nome VARCHAR(45)
);
 
CREATE TABLE `tipo de notícia` (
    idtipo_de_noticia INT PRIMARY KEY AUTO_INCREMENT,
    evento VARCHAR(45)
);
 
CREATE TABLE Categorias (
    idCategorias INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(45),
    tipo_de_noticia_idtipo_de_noticia INT,
    FOREIGN KEY (tipo_de_noticia_idtipo_de_noticia) REFERENCES `tipo de notícia`(idtipo_de_noticia)
);
 
CREATE TABLE Notícias (
    idnotícia INT PRIMARY KEY AUTO_INCREMENT,
    Título VARCHAR(45),
    corpo VARCHAR(45),
    tipo_de_noticia_idtipo_de_noticia INT,
    FOREIGN KEY (tipo_de_noticia_idtipo_de_noticia) REFERENCES `tipo de notícia`(idtipo_de_noticia)
);
 
CREATE TABLE Tags (
    idTags INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(45),
    Notícias_idnotícia INT,
    Notícias_tipo_de_noticia_idtipo_de_noticia INT,
    Notícias_Usuarios_idUsuarios INT,
    FOREIGN KEY (Notícias_idnotícia) REFERENCES Notícias(idnotícia),
    FOREIGN KEY (Notícias_tipo_de_noticia_idtipo_de_noticia) REFERENCES `tipo de notícia`(idtipo_de_noticia),
    FOREIGN KEY (Notícias_Usuarios_idUsuarios) REFERENCES Usuarios(idUsuarios)
);