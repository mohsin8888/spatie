'use client'

import { useForm } from 'react-hook-form'
import { useRouter } from 'next/navigation'
import { useEffect } from 'react'
import Link from 'next/link'
import toast from 'react-hot-toast'

type FormData = {
  name: string
  email: string
  password: string
}

export default function EditUser({ params }: { params: { id: string } }) {
  const router = useRouter()
  const { register, handleSubmit, formState: { errors }, setValue } = useForm<FormData>()

  useEffect(() => {
    const fetchUser = async () => {
      try {
        const response = await fetch(`/api/users/${params.id}`)
        if (!response.ok) throw new Error('Failed to fetch user')
        const user = await response.json()
        setValue('name', user.name)
        setValue('email', user.email)
      } catch (error) {
        toast.error('Failed to fetch user')
        router.push('/')
      }
    }

    fetchUser()
  }, [params.id, router, setValue])

  const onSubmit = async (data: FormData) => {
    try {
      const response = await fetch(`/api/users/${params.id}`, {
        method: 'PUT',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify(data),
      })

      if (!response.ok) throw new Error('Failed to update user')

      toast.success('User updated successfully')
      router.push('/')
      router.refresh()
    } catch (error) {
      toast.error('Failed to update user')
    }
  }

  return (
    <div className="max-w-2xl mx-auto">
      <div className="flex justify-between items-center mb-4">
        <h1 className="text-2xl font-bold">Edit User</h1>
        <Link
          href="/"
          className="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600"
        >
          Dashboard
        </Link>
      </div>
      <form onSubmit={handleSubmit(onSubmit)} className="space-y-4">
        <div>
          <label className="block text-sm font-medium mb-1">Name</label>
          <input
            {...register('name', { required: 'Name is required' })}
            className="w-full p-2 border rounded"
          />
          {errors.name && (
            <p className="text-red-500 text-sm">{errors.name.message}</p>
          )}
        </div>

        <div>
          <label className="block text-sm font-medium mb-1">Email</label>
          <input
            type="email"
            {...register('email', { required: 'Email is required' })}
            className="w-full p-2 border rounded"
          />
          {errors.email && (
            <p className="text-red-500 text-sm">{errors.email.message}</p>
          )}
        </div>

        <div>
          <label className="block text-sm font-medium mb-1">Password</label>
          <input
            type="password"
            {...register('password')}
            className="w-full p-2 border rounded"
            placeholder="Leave blank to keep current password"
          />
        </div>

        <button
          type="submit"
          className="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600"
        >
          Update User
        </button>
      </form>
    </div>
  )
} 