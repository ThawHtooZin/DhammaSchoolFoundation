import { publicContentRequest, validateCollection } from './publicContentApi.js'

async function collection(path, signal) {
  return validateCollection(await publicContentRequest(path, signal))
}

export const getMagazineIssues = (signal, page = 1) => collection(`/media/magazines${page > 1 ? `?page=${page}` : ''}`, signal)
export const getMagazineJournals = (signal, page = 1) => collection(`/media/magazines-journals${page > 1 ? `?page=${page}` : ''}`, signal)
export const getGrades = (signal) => collection('/media/grades', signal)
export const getGradeSongs = (gradeId, signal) => collection(`/media/grades/${encodeURIComponent(gradeId)}/songs`, signal)
export const getDhammaSongs = (signal) => collection('/media/dhamma-songs', signal)

export function localized(value, language) {
  if (typeof value === 'string') return value
  return value?.[language] || value?.en || ''
}
