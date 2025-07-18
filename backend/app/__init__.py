from flask import Flask
from flask_sqlalchemy import SQLAlchemy
from flask_migrate import Migrate

app = Flask(__name__)
# app.config['SQLALCHEMY_DATABASE_URI'] = 'sqlite:///app.db'
app.config['SQLALCHEMY_DATABASE_URI'] = 'postgresql://postgres:[YOUR-PASSWORD]@db.mrcqojtfrwfdxigqhbxk.supabase.co:5432/postgres'
db = SQLAlchemy(app)
migrate = Migrate(app, db)

from app import routes, models
