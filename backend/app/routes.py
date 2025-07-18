from app import app, db
from flask import request, jsonify
from app.models import Student

@app.route('/students', methods=['POST'])
def create_student():
    data = request.get_json()
    new_student = Student(
        first_name=data['first_name'],
        last_name=data['last_name'],
        date_of_birth=data['date_of_birth'],
        gender=data.get('gender'),
        address=data.get('address'),
        phone_number=data.get('phone_number'),
        email=data['email']
    )
    db.session.add(new_student)
    db.session.commit()
    return jsonify(new_student.to_dict()), 201

@app.route('/students', methods=['GET'])
def get_students():
    students = Student.query.all()
    return jsonify([student.to_dict() for student in students])

@app.route('/students/<int:id>', methods=['GET'])
def get_student(id):
    student = Student.query.get_or_404(id)
    return jsonify(student.to_dict())

@app.route('/students/<int:id>', methods=['PUT'])
def update_student(id):
    student = Student.query.get_or_404(id)
    data = request.get_json()
    student.first_name = data.get('first_name', student.first_name)
    student.last_name = data.get('last_name', student.last_name)
    student.date_of_birth = data.get('date_of_birth', student.date_of_birth)
    student.gender = data.get('gender', student.gender)
    student.address = data.get('address', student.address)
    student.phone_number = data.get('phone_number', student.phone_number)
    student.email = data.get('email', student.email)
    db.session.commit()
    return jsonify(student.to_dict())

@app.route('/students/<int:id>', methods=['DELETE'])
def delete_student(id):
    student = Student.query.get_or_404(id)
    db.session.delete(student)
    db.session.commit()
    return '', 204
