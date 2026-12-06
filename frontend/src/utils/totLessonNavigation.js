export function resolveTotLessonGradeId(routeGradeId, lesson) {
  const lessonGradeId = lesson?.grade?.id
  if (routeGradeId == null || lessonGradeId == null || String(routeGradeId) !== String(lessonGradeId)) {
    return null
  }

  return String(lessonGradeId)
}

export function totGradeRoute(gradeId) {
  return `/tot/grade/${encodeURIComponent(String(gradeId))}`
}

export function totLessonRoute(gradeId, lessonId) {
  return `${totGradeRoute(gradeId)}/lesson/${encodeURIComponent(String(lessonId))}`
}
