import React, { useState, useEffect } from 'react';
import studentService from '../services/studentService';

const Student = () => {
  const [students, setStudents] = useState([]);
  const [form, setForm] = useState({
    first_name: '',
    last_name: '',
    date_of_birth: '',
    gender: '',
    address: '',
    phone_number: '',
    email: '',
  });
  const [editing, setEditing] = useState(false);
  const [currentId, setCurrentId] = useState(null);

  useEffect(() => {
    loadStudents();
  }, []);

  const loadStudents = async () => {
    const response = await studentService.getStudents();
    setStudents(response.data);
  };

  const handleChange = (e) => {
    setForm({ ...form, [e.target.name]: e.target.value });
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    if (editing) {
      await studentService.updateStudent(currentId, form);
    } else {
      await studentService.createStudent(form);
    }
    loadStudents();
    resetForm();
  };

  const handleEdit = (student) => {
    setForm(student);
    setEditing(true);
    setCurrentId(student.id);
  };

  const handleDelete = async (id) => {
    await studentService.deleteStudent(id);
    loadStudents();
  };

  const resetForm = () => {
    setForm({
      first_name: '',
      last_name: '',
      date_of_birth: '',
      gender: '',
      address: '',
      phone_number: '',
      email: '',
    });
    setEditing(false);
    setCurrentId(null);
  };

  return (
    <div>
      <h1>Students</h1>
      <form onSubmit={handleSubmit}>
        <input type="text" name="first_name" value={form.first_name} onChange={handleChange} placeholder="First Name" required />
        <input type="text" name="last_name" value={form.last_name} onChange={handleChange} placeholder="Last Name" required />
        <input type="date" name="date_of_birth" value={form.date_of_birth} onChange={handleChange} required />
        <input type="text" name="gender" value={form.gender} onChange={handleChange} placeholder="Gender" />
        <input type="text" name="address" value={form.address} onChange={handleChange} placeholder="Address" />
        <input type="text" name="phone_number" value={form.phone_number} onChange={handleChange} placeholder="Phone Number" />
        <input type="email" name="email" value={form.email} onChange={handleChange} placeholder="Email" required />
        <button type="submit">{editing ? 'Update' : 'Create'}</button>
        {editing && <button onClick={resetForm}>Cancel</button>}
      </form>
      <table>
        <thead>
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          {students.map((student) => (
            <tr key={student.id}>
              <td>{student.first_name} {student.last_name}</td>
              <td>{student.email}</td>
              <td>
                <button onClick={() => handleEdit(student)}>Edit</button>
                <button onClick={() => handleDelete(student.id)}>Delete</button>
              </td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
};

export default Student;
